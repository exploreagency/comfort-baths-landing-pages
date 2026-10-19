/**
 * Lead Tracking
 *
 * Stores URL-parameter tracking values in cookies and fills the hidden
 * Contact Form 7 fields from them. This runs in the browser, not in PHP,
 * because the pages can be served from a page cache. See docs/tracking.md.
 */
const COOKIE_MAX_AGE = 2592000; // 30 days

export const readCookie = ( name, cookieString ) => {
  const prefix = `${ encodeURIComponent( name ) }=`;
  const match = cookieString.split( '; ' ).find( cookie => cookie.startsWith( prefix ) );

  if ( match === undefined ) return '';

  try {
    return decodeURIComponent( match.slice( prefix.length ) );
  } catch {
    return '';
  }
}

/**
 * Whether a parameter's cookie should be written: only for a non-empty value
 * that differs from the stored one.
 */
export const shouldWriteCookie = ( urlValue, cookieValue ) => {
  return urlValue !== null && urlValue !== '' && urlValue !== cookieValue;
}

/**
 * The current address without its #fragment, with every stored ad parameter
 * it lacks appended. Parameters already in the address are kept as they are.
 */
export const buildPageUrl = ( href, storedValues ) => {
  const address = href.split( '#' )[ 0 ];
  const queryIndex = address.indexOf( '?' );
  const query = new URLSearchParams( queryIndex === -1 ? '' : address.slice( queryIndex + 1 ) );

  const missing = Object.keys( storedValues )
    .filter( name => storedValues[ name ] !== '' && ! query.has( name ) )
    .map( name => `${ encodeURIComponent( name ) }=${ encodeURIComponent( storedValues[ name ] ) }` );

  if ( missing.length === 0 ) return address;

  let separator = '&';
  if ( queryIndex === -1 ) separator = '?';
  else if ( address.endsWith( '?' ) || address.endsWith( '&' ) ) separator = '';

  return address + separator + missing.join( '&' );
}

const writeCookie = ( name, value ) => {
  const secure = window.location.protocol === 'https:' ? '; Secure' : '';

  document.cookie = `${ encodeURIComponent( name ) }=${ encodeURIComponent( value ) }; max-age=${ COOKIE_MAX_AGE }; path=/; SameSite=Lax${ secure }`;
}

const fillFields = ( name, value ) => {
  document.querySelectorAll( `form.wpcf7-form input[name="${ name }"]` ).forEach( input => {
    input.value = value;
  } );
}

const initTracking = () => {
  const config = window.comfortBathsLpsTracking;

  if ( config === undefined ) return;

  const query = new URLSearchParams( window.location.search );
  const values = {};

  // A value in the current URL is written to its cookie first, so it wins.
  config.params.forEach( name => {
    const urlValue = query.get( name );

    if ( shouldWriteCookie( urlValue, readCookie( name, document.cookie ) ) ) {
      writeCookie( name, urlValue );
    }

    values[ name ] = readCookie( name, document.cookie );
  } );

  // Always set the field, even to empty, so a value baked into a cached page
  // (e.g. by an old `default:get` option) never reaches another visitor.
  config.params.forEach( name => fillFields( name, values[ name ] ) );

  const urlParamValues = {};
  config.urlParams.forEach( name => {
    urlParamValues[ name ] = values[ name ];
  } );

  const pageUrl = buildPageUrl( window.location.href, urlParamValues );
  config.urlFields.forEach( name => fillFields( name, pageUrl ) );
}

if ( document.readyState === 'loading' ) {
  document.addEventListener( 'DOMContentLoaded', initTracking );
} else {
  initTracking();
}
