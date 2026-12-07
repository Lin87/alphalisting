import { createSlotFill } from '@wordpress/components';

export const { Fill, Slot } = createSlotFill( 'AlphaListingLayout' );

const Layout = ( { children } ) => <Fill>{ children }</Fill>;

Layout.Slot = Slot;

export default Layout;
