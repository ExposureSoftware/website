const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */

mix.js('resources/js/app.js', 'public/js').vue()
    .scripts(
        [
            'resources/js/wow.min.js',
        ],
        'public/js/prereqs.js',
    )
    .less('resources/less/app.less', 'public/css/app.css')
    .sass('resources/scss/style.scss', 'public/css/style.css')
    .styles([
        'resources/css/slick.css',
        'resources/css/font-awesome.min.css',
        'resources/css/LineIcons.css',
        'resources/css/animate.css',
        'resources/css/magnific-popup.css',
        'resources/css/bootstrap.min.css',
        'resources/css/default.css',
    ], 'public/css/all.css');
// style.css and app.css are built above and linked separately after all.css
// (see home.blade.php). Concatenating them here raced their compilation.

if (mix.inProduction()) {
    mix.version();
}
