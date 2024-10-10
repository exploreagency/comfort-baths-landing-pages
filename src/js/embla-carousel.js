import EmblaCarousel from "embla-carousel";

/**
 * Collective Functions
 */
const addPrevNextBtnsClickHandlers = ( emblaApi, prevBtn, nextBtn ) => {
  if ( emblaApi !== null ) {
    prevBtn.addEventListener( 'click', emblaApi.scrollPrev, false );
    nextBtn.addEventListener( 'click', emblaApi.scrollNext, false );
  }
}

/**
 * Featured Testimonials Carousel
 */
const TESTIMONIALS_OPTIONS = {
  loop: true
};

const testimonialsEmblaNode = document.querySelector( '.testimonials' ) !== null ?
  document.querySelector( '.testimonials' ) :
  null;
const testimonialsViewportNode = testimonialsEmblaNode !== null ?
  testimonialsEmblaNode.querySelector( '.testimonials__viewport' ) :
  null;
const testimonialsPrevBtnNode = testimonialsEmblaNode !== null ?
  testimonialsEmblaNode.querySelector( '.testimonials__button--prev' ) :
  null;
const testimonialsNextBtnNode = testimonialsEmblaNode !== null ?
  testimonialsEmblaNode.querySelector( '.testimonials__button--next' ) :
  null;

const testimonialsEmblaApi = testimonialsEmblaNode !== null ?
  EmblaCarousel( testimonialsViewportNode, TESTIMONIALS_OPTIONS ) :
  null;

const testimonialsRemovePrevNextBtnsClickHandlers = addPrevNextBtnsClickHandlers(
  testimonialsEmblaApi,
  testimonialsPrevBtnNode,
  testimonialsNextBtnNode
);

if ( testimonialsEmblaApi !== null ) testimonialsEmblaApi.on( 'destroy', testimonialsRemovePrevNextBtnsClickHandlers );
