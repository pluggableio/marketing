## Marketing toolkit for Pluggable plugins


### Placement

Shows an "Increase Revenue" button for WC Affiliate in the "WooCommerce Status" card of the WP dashboard.
Clicking it opens a popup that introduces WC Affiliate, with an "Install Now" (or "Activate Now") button.
Create it in the host plugin on admin requests, including AJAX ones, as WooCommerce loads the card over AJAX:

```php
if ( is_admin() ) {
	new \Pluggable\Marketing\Placement();
}
```

It appears only when WooCommerce builds the card, WC Affiliate is not active and the user can install
(or activate) it. Each user can dismiss it. Several host plugins can create it; it shows once.

To turn it off for the whole site:

```php
add_filter( 'pl_wc_affiliate_placement_enabled', '__return_false' );
```
