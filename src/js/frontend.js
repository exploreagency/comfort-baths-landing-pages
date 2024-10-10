import Alpine from "alpinejs";

/**
 * Services Accordion
 */
Alpine.store( 'servicesAccordion', {
  tab: 0
});

Alpine.data( 'servicesAccordion', ( idx ) => ({
  init() {
    this.idx = idx;
  },
  idx: -1,

  handleClick() {
    this.$store.servicesAccordion.tab = this.$store.servicesAccordion.tab === this.idx ? 0 : this.idx;
  },

  handleToggle() {
    return this.$store.servicesAccordion.tab === this.idx ? `max-height: ${ this.$refs.tab.scrollHeight }px` : '';
  },

  handleTabToggle() {
    return this.$store.servicesAccordion.tab === this.idx ? 'transform: rotate( 180deg )' : '';
  }
}));

/**
 * Alpine init
 */
window.Alpine = Alpine;

Alpine.start();