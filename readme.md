## Marketing toolkit for Pluggable plugins


### Promote_WCA

Shows an "Increase Revenue" button for WC Affiliate in the "WooCommerce Status" card of the WP dashboard.
Clicking it opens a popup that introduces WC Affiliate, with an "Install for free" (or "Activate for free") button.
That button installs WC Affiliate from WordPress.org and activates it in one step.

Create it in the host plugin on admin requests, including AJAX ones, as WooCommerce loads the card over AJAX:

```php
if ( is_admin() ) {
	new \Pluggable\Marketing\Promote_WCA();
}
```

It appears only when WooCommerce builds the card, WC Affiliate is not active and the user can install
(or activate) it. Each user can dismiss it. With several host plugins it shows once.

To turn it off, from a host plugin or the site's own code (this hides it for the whole site):

```php
add_filter( 'pl_promote_wca_enabled', '__return_false' );
```
