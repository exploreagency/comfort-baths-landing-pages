const wrapper = document.querySelector( '.wrapper' );

document.querySelector( '.slider' ).addEventListener( 'input', ( e ) => {
  wrapper.style.setProperty( '--position', `${ e.target.value }%` );
});
