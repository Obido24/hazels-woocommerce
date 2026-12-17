/* global jQuery */
(( $ ) => {
  $( document.body ).on( 'adding_to_cart', ( event, button ) => {
    button?.addClass( 'is-adding' );
  } );

  $( document.body ).on( 'added_to_cart', ( event, fragments, hash, button ) => {
    button?.removeClass( 'is-adding' ).addClass( 'added' );
    window.setTimeout( () => button?.removeClass( 'added' ), 1000 );
  } );
})( jQuery );
