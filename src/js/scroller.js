const wrapper = document.querySelector( '.wrapper' );
const slider = document.querySelector( '.slider' );

if ( wrapper !== null && slider !== null ) {
  slider.addEventListener( 'input', ( e ) => {
    wrapper.style.setProperty( '--position', `${ e.target.value }%` );
  });
}
