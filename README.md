# Kwalbum Without Albums
It's Kwalbum, which is a digital photo album started in the early 2000s, except without albums.
Photos are groups by location, date, people, and tags instead.

## Installation
1. Install Konine from https://github.com/hospicedev/konine
1. Make sure Konine's database module has been enabled and configured.
1. `npm install` inside the kwalbum directory
1. Move the kwalbum directory to Konine's modules directory.
1. Configure Konine to use the Kwalbum module.
   In your app/bootstrap.php file add
   `'kwalbum' => MODPATH.'kwalbum',`
   after
   `Kohana::modules(array(`
1. Also make sure that
   `'database'   => MODPATH.'database',   // Database access`
   and
   `'image'      => MODPATH.'image',      // Image manipulation`
   are uncommented and enabled for those modules.
1. Create a writable directory for items to be uploaded to.  The default
   configured location is application/items
1. Optionally, copy modules/kwalbum/config/kwalbum.php to
   app/config/kwalbum.php and edit there to ensure it is not
   overwritten when the Kwalbum module is updated.
1. Open Kwalbum in your web browser and go to the install page.
   If Kwalbum is at http://localhost/kwalbum then the install page
   is at http://localhost/kwalbum/~install

## Requirements
- Konine 3.4.2+
- PHP 8.4+
- GD module for PHP
- MySQL 5.1+
