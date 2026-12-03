## Marketing toolkit for Pluggable plugins


### Placement

Shows an "Increase Revenue" button for WC Affiliate in the "WooCommerce Status" card of the WP dashboard.
Clicking it opens a popup that introduces WC Affiliate, with an "Install for free" (or "Activate for free") button.
That button installs WC Affiliate from WordPress.org and activates it in one step.
Host plugins need no code: Composer loads it with their `vendor/autoload.php`. Updating the package
and releasing the plugin is enough.

It appears only when WooCommerce builds the card, WC Affiliate is not active and the user can install
(or activate) it. Each user can dismiss it. With several host plugins it shows once.

To turn it off, from a host plugin or the site's own code (this hides it for the whole site):

```php
add_filter( 'pl_wc_affiliate_placement_enabled', '__return_false' );
```
