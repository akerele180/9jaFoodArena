AFRICAN FOOD ARENA - WordPress theme for WooCommerce take-out
==============================================================

WHAT YOU GET
- Homepage: hero, menu categories, popular dishes, how ordering works, pickup/delivery info
- Menu page with category filters and photo-led dish cards (one-tap "Add")
- Slide-out cart that opens when a dish is added
- Pickup / Delivery switch in the top bar and at checkout
- Checkout asks for an address only when the customer chooses delivery
- "When do you want it?" time slots built from your opening hours
- Order type and requested time appear in the admin order screen and in emails
- Mobile-first, keyboard friendly, branded with your logo

SET UP (about 20 minutes)
1. Appearance > Themes > Add New > Upload Theme. Upload african-food-arena.zip and Activate.
2. Plugins > Add New: install and activate WooCommerce. In its setup wizard choose
   United States, USD, and tick "physical products".
   If you activated WooCommerce AFTER the theme, a yellow banner appears in the admin:
   click "Switch them now". (The theme needs the classic Cart and Checkout pages.)
3. Appearance > Customize > African Food Arena. Set your hero headline and photo,
   phone, address, hours, opening/closing time and delivery area.
   The sample phone number (555) and address are placeholders. Replace them.
4. Appearance > Menus. Create a menu (Home, Menu = your Shop page, My account),
   assign it to "Primary menu". Optional: a second menu for "Footer menu".
5. Products > Categories: add categories (Rice & Grills, Soups, Sides, Drinks...) with an image each.
   Products > Add New: use SQUARE photos (1000 x 1000 px or larger), a price,
   and a one-line Short description (it appears on the dish card).
   Do NOT tick "Virtual": dishes must be physical so pickup/delivery options appear.
   Star a few products as Featured to choose what shows under "Popular right now".

PICKUP AND DELIVERY  (WooCommerce > Settings > Shipping)
Zone 1: "Delivery area"
  - Region: United States, then "Limit to specific ZIP/postcodes" and list the ZIP codes you deliver to
  - Methods: Flat rate (rename it "Delivery", set your fee) and Local pickup (rename it "Pickup", cost 0)
Zone 2: "Everywhere else"
  - Region: United States (no ZIP limit)
  - Method: Local pickup (rename "Pickup")
Put the Delivery area zone ABOVE the other zone (drag to reorder).
Use the "Local pickup" method added inside a zone, not the separate Blocks-only pickup setting.
Customers outside your ZIP codes only see Pickup, and the checkout tells them delivery isn't available.

PAYMENTS FOR THE US  (WooCommerce > Settings > Payments)
- Stripe: cards, Apple Pay, Google Pay (plugin: "Stripe for WooCommerce" by Stripe)
- PayPal: plugin "PayPal Payments" by WooCommerce
- Square: plugin "Square for WooCommerce" if you use Square in the restaurant
- Optional: enable "Cash on delivery" and rename it "Pay at pickup / on delivery"

SALES TAX  (WooCommerce > Settings > General and Tax)
Enable taxes, add your state/local rate, and set "Calculate tax based on" to "Shop base address"
(simplest for a restaurant where pickup customers do not enter an address).
Ask your accountant how prepared food is taxed in your state.

NEW ORDER ALERTS  (WooCommerce > Settings > Emails > New order)
Set the recipient to the kitchen's email so every order arrives instantly.

NOTES
- Fonts (Baloo 2 and Figtree) load from Google Fonts.
- Hours are one set of times every day and must close before midnight. For different weekly hours,
  edit the display text in the Customizer and leave the times as your widest hours.
- Template overrides for WooCommerce live in /woocommerce (content-product.php, checkout/form-checkout.php).
- Test one full order (pickup, then delivery) in WooCommerce test mode before going live.
