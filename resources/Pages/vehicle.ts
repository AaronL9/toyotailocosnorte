import axios from "axios";
import Swal from "sweetalert2";

type VariantColor = { name: string; hex: string; image: string };

type Variant = {
  id: number;
  model: string;
  image: string;
  showPrice: boolean;
  price: string;
  priceMonth: string;
  colors: VariantColor[];
};

/**
 * Vehicle (single) showroom page: Alpine component for the vehicle detail view.
 * Provides showSpecs() to open the specifications <dialog>.
 */
export default function VehiclePage() {
  /**
   * Photo + color swatches of one variant. Used by the featured vehicle at the
   * top of the page and by every variant card.
   */
  Alpine.data("variantViewer", (initial: Variant) => ({
    variant: initial,
    // -1 when the primary photo has no color assigned
    colorIndex: initial.colors.findIndex((color) => color.image === initial.image),
    isLoading: true,

    get image(): string {
      return this.variant.colors[this.colorIndex]?.image ?? this.variant.image;
    },

    get colorName(): string {
      return this.variant.colors[this.colorIndex]?.name ?? "";
    },

    show(variant: Variant, colorIndex: number) {
      const previousImage = this.image;
      this.variant = variant;
      this.colorIndex = colorIndex;
      // An unchanged src never fires "load", so only show the spinner on a real change
      if (this.image !== previousImage) this.isLoading = true;
    },

    pickColor(index: number) {
      this.show(this.variant, index);
    },
  }));

  /** Variant cards carousel: native scroll-snap (swipeable) with previous/next buttons. */
  Alpine.data("variantSlider", () => ({
    atStart: true,
    atEnd: true,

    init() {
      // also fires once on observe, and again when the cards are laid out or resized
      new ResizeObserver(() => this.update()).observe(this.$refs.track);
    },

    update() {
      const { scrollLeft, scrollWidth, clientWidth } = this.$refs.track;
      this.atStart = scrollLeft <= 1;
      this.atEnd = scrollLeft + clientWidth >= scrollWidth - 1;
    },

    /** Scroll by one card; direction is -1 (previous) or 1 (next). */
    slide(direction: number) {
      const track = this.$refs.track;
      const card = track.querySelector<HTMLElement>(":scope > div");
      if (!card) return;
      const gap = parseFloat(getComputedStyle(track).columnGap) || 0;
      track.scrollBy({ left: direction * (card.offsetWidth + gap) });
    },
  }));

  Alpine.data("vehiclePage", (variants: Variant[], selectedId: number) => ({
    variants,
    selectedId,

    findVariant(id: number) {
      return this.variants.find((variant) => variant.id === id);
    },

    /** Feature a variant (in the color picked on its card) at the top of the page. */
    selectVariant(variant: Variant, colorIndex: number) {
      this.selectedId = variant.id;
      window.dispatchEvent(new CustomEvent("variant-selected", { detail: { variant, colorIndex } }));

      const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
      document.getElementById("vehicle-overview")?.scrollIntoView({
        behavior: reduceMotion ? "auto" : "smooth",
        block: "start",
      });
    },

    specsTitle: "",
    specs: {} as Record<string, { spec_title: string; vs_value: string }[]>,

    /** Open the specifications dialog of one variant, scrolled to the top. */
    showSpecs(title: string, specs: Record<string, { spec_title: string; vs_value: string }[]>) {
      this.specsTitle = title;
      this.specs = specs;
      this.$nextTick(() => {
        (this.$refs.specDialog as HTMLDialogElement).showModal();
        this.$refs.specBody.scrollTop = 0;
      });
    },

    async onSubmitContact(e: Event) {
      const form = e.target;

      if (!(form instanceof HTMLFormElement)) return;

      try {
        const { data } = await axios.post('/api/inquiry', form, {
          headers: {
            'Content-Type': 'application/json'
          }
        })

        const csrf_field = document.getElementById('csrf_field') as HTMLInputElement;
        csrf_field.value = data.csrf_token

        Swal.fire({
          title: 'Success',
          icon: 'success',
          text: 'Your message has been sent',
          showCloseButton: true,
        })

        form.reset();

      } catch (error) {

      }
    }
  }));
}
