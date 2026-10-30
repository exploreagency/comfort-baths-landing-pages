document.querySelectorAll( '.wrapper' ).forEach( ( wrapper ) => {
  const slider = wrapper.querySelector( '.slider' );

  if ( slider === null ) {
    return;
  }

  slider.addEventListener( 'input', ( e ) => {
    wrapper.style.setProperty( '--position', `${ e.target.value }%` );
  });
});
