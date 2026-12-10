<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\Categorycontroller;
use App\Http\Controllers\Admin\Blogcontroller;
use App\Http\Controllers\Admin\Testimonialcontroller;
use App\Http\Controllers\Admin\Seopagecontroller;
use App\Http\Controllers\Admin\Medialibrarycontroller;
use App\Http\Controllers\Admin\Productcontroller;
use App\Http\Controllers\Admin\Companysettingscontroller;
use App\Http\Controllers\Admin\Sociallinkscontroller;
use App\Http\Controllers\Admin\Emailsettingscontroller;
use App\Http\Controllers\Admin\Commoncodescontroller;
use App\Http\Controllers\Admin\Mediagallerycontroller;
use App\Http\Controllers\Admin\Bannercontroller;
use App\Http\Controllers\Admin\Linkbrochurecontroller;
use App\Http\Controllers\Admin\SeoFilesController;
$adminPrefix = config('constants.admin_prefix');

Route::prefix($adminPrefix)->group(function(){

    /*
    |--------------------------------------------------------------------------
    | Guest Routes
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/login',
        [AuthController::class,'login']
    )->name('login');

    Route::post(
        '/login-check',
        [AuthController::class,'loginCheck']
    );

    /*
    |--------------------------------------------------------------------------
    | Auth Routes
    |--------------------------------------------------------------------------
    */

    Route::middleware('auth:admin')->group(function () {

        Route::get(
            '/dashboard',
            [AuthController::class,'dashboard']
        );

        Route::get(
            '/logout',
            [AuthController::class,'logout']
        );

        /*
        |--------------------------------------------------------------------------
        | Category Routes
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/category',
            [Categorycontroller::class,'category']
        );

        Route::post(
            '/category-submit',
            [Categorycontroller::class,'submitForm']
        );

        Route::get(
            '/categories',
            [CategoryController::class, 'categoriespage']
        );

        Route::get(
            '/categories-data',
            [CategoryController::class, 'categoriesData']
        );

        Route::delete(
            '/category/delete/{id}',
            [CategoryController::class, 'deletecategory']
        );

        Route::post(
            'category/delete-image',
            [CategoryController::class, 'deleteImage']
        );

        Route::get(
            '/category/edit/{id}',
            [CategoryController::class, 'editcategory']
        );

        Route::post(
            '/category/update-short-order',
            [CategoryController::class, 'updateShortOrder']
        );

        /*
        |--------------------------------------------------------------------------
        | Products Routes
        |--------------------------------------------------------------------------
        */
        Route::get(
            '/product-export',
            [ProductController::class, 'exportProducts']
        );
        Route::view('/product-import', 'admin.product-import');
        Route::post(
            '/products-import',
            [ProductController::class, 'importProducts']
        );

        Route::get(
            '/product',
            [Productcontroller::class,'product']
        );

        Route::post(
            '/product-submit',
            [Productcontroller::class,'submitForm']
        );

        Route::get(
            '/products',
            [Productcontroller::class, 'productspage']
        );

        Route::get(
            '/products-data',
            [Productcontroller::class, 'productsData']
        );

         Route::delete(
            '/product/delete/{id}',
            [Productcontroller::class, 'deleteproduct']
        );

        Route::get(
            '/product/edit/{id}',
            [Productcontroller::class, 'editproduct']
        );

        Route::post(
            '/product/update-short-order',
            [Productcontroller::class, 'updateShortOrder']
        );

        Route::delete(
            '/product-image/delete/{id}',
            [ProductController::class, 'deleteProductImage']
        );

        Route::post(
            'product/delete-image',
            [ProductController::class, 'deleteImage']
        );

        /*
        |--------------------------------------------------------------------------
        | Blog Routes
        |--------------------------------------------------------------------------
        */
        Route::get(
            '/blog',
            [Blogcontroller::class,'blog']
        );

        Route::post(
            '/blog-submit',
            [Blogcontroller::class,'submitForm']
        );

        Route::get(
            '/blogs',
            [Blogcontroller::class, 'blogspage']
        );

        Route::get(
            '/pages',
            [Blogcontroller::class, 'blogspage']
        );

        Route::get(
            '/blogs-data/{type}',
            [Blogcontroller::class, 'blogsData']
        );

        Route::delete(
            '/blog/delete/{id}',
            [Blogcontroller::class, 'deleteblog']
        );

        Route::post(
            'blog/delete-image',
            [Blogcontroller::class, 'deleteImage']
        );

        Route::get(
            '/blog/edit/{id}',
            [Blogcontroller::class, 'editblog']
        );
        
        Route::post(
            '/blog/update-short-order',
            [Blogcontroller::class, 'updateShortOrder']
        );

        /*
        |--------------------------------------------------------------------------
        | Testimonial Routes
        |--------------------------------------------------------------------------
        */
        Route::get(
            '/testimonial',
            [Testimonialcontroller::class,'testimonial']
        );

        Route::post(
            '/testimonial-submit',
            [Testimonialcontroller::class,'submitForm']
        );

        Route::get(
            '/testimonials-data',
            [Testimonialcontroller::class, 'testimonialsData']
        );

        Route::delete(
            '/testimonial/delete/{id}',
            [Testimonialcontroller::class, 'deletetestimonial']
        );

        Route::post(
            'testimonial/delete-image',
            [Testimonialcontroller::class, 'deleteImage']
        );

        Route::get(
            '/testimonial/edit/{id}',
            [Testimonialcontroller::class, 'edittestimonial']
        );

        Route::post(
            '/testimonial/update-short-order',
            [Testimonialcontroller::class, 'updateShortOrder']
        );

        /*
        |--------------------------------------------------------------------------
        | Media Library Routes
        |--------------------------------------------------------------------------
        */
        Route::get(
            '/media-library',
            [Medialibrarycontroller::class,'medialibrary']
        );

        Route::post(
            '/media-library-submit',
            [Medialibrarycontroller::class,'submitForm']
        );

        Route::get(
            '/media-library-data',
            [Medialibrarycontroller::class, 'medialibraryData']
        );

        Route::delete(
            '/media-library/delete/{id}',
            [Medialibrarycontroller::class, 'deletemedialibrary']
        );

        Route::post(
            'media-library/delete-image',
            [Medialibrarycontroller::class, 'deleteImage']
        );

        Route::get(
            '/media-library/edit/{id}',
            [Medialibrarycontroller::class, 'editmedialibrary']
        );

        Route::post(
            '/media-library/update-short-order',
            [Medialibrarycontroller::class, 'updateShortOrder']
        );


                /*
        |--------------------------------------------------------------------------
        | Banner Routes
        |--------------------------------------------------------------------------
        */
        Route::get(
            '/banners',
            [Bannercontroller::class,'banner']
        );

        Route::post(
            '/banners-submit',
            [Bannercontroller::class,'submitForm']
        );

        Route::get(
            '/banners-data',
            [Bannercontroller::class, 'bannersData']
        );

        Route::delete(
            '/banners/delete/{id}',
            [Bannercontroller::class, 'deletebanner']
        );

        Route::post(
            '/banners/delete-image',
            [Bannercontroller::class, 'deleteImage']
        );

        Route::get(
            '/banners/edit/{id}',
            [Bannercontroller::class, 'editbanner']
        );



            /*
        |--------------------------------------------------------------------------
        | Links / Brochure Routes
        |--------------------------------------------------------------------------
        */
        Route::get('/links-brochure', [Linkbrochurecontroller::class,'linkbrochure']);
        Route::post('/links-brochure-submit', [Linkbrochurecontroller::class,'submitForm']);
        Route::get('/links-brochure-data', [Linkbrochurecontroller::class,'linkbrochureData']);
        Route::get('/links-brochure/edit/{id}', [Linkbrochurecontroller::class,'editlinkbrochure']);
        Route::delete('/links-brochure/delete/{id}', [Linkbrochurecontroller::class,'deletelinkbrochure']);
        Route::post('/links-brochure/delete-file', [Linkbrochurecontroller::class,'deleteFile']);

        Route::get('/link-categories-list', [Linkbrochurecontroller::class,'categoriesList']);
        Route::post('/link-category-submit', [Linkbrochurecontroller::class,'categorySubmit']);
        Route::delete('/link-category/delete/{id}', [Linkbrochurecontroller::class,'deleteCategory']);

        /*
        |--------------------------------------------------------------------------
        | SEO Pages Routes
        |--------------------------------------------------------------------------
        */
        Route::get(
            '/seo-page',
            [Seopagecontroller::class,'seopage']
        );

        Route::post(
            '/seopage-submit',
            [Seopagecontroller::class,'submitForm']
        );

        Route::get(
            '/seo-pages-data',
            [Seopagecontroller::class, 'seoPagesData']
        );

        Route::delete(
            '/seo-page/delete/{id}',
            [Seopagecontroller::class, 'deleteseopage']
        );

        Route::get(
            '/seo-page/edit/{id}',
            [Seopagecontroller::class, 'editseopage']
        );

        /*
        |--------------------------------------------------------------------------
        | Website Settings Routes
        |--------------------------------------------------------------------------
        */
        Route::get(
            '/company-settings',
            [Companysettingscontroller::class,'companysettings']
        );

        Route::post(
            '/company-settings-submit',
            [Companysettingscontroller::class,'submitForm']
        );

        Route::post(
            'company-settings/delete-image',
            [Companysettingscontroller::class, 'deleteImage']
        );

        /*
        |--------------------------------------------------------------------------
        | Social Links Routes
        |--------------------------------------------------------------------------
        */
        Route::get(
            '/social-links',
            [Sociallinkscontroller::class,'sociallinks']
        );

        Route::post(
            '/social-links-submit',
            [Sociallinkscontroller::class,'submitForm']
        );

        /*
        |--------------------------------------------------------------------------
        | Email Settings Routes
        |--------------------------------------------------------------------------
        */
        Route::get(
            '/email-settings',
            [Emailsettingscontroller::class,'emailsettings']
        );

        Route::post(
            '/email-settings-submit',
            [Emailsettingscontroller::class,'submitForm']
        );

        /*
        |--------------------------------------------------------------------------
        | Common Codes Routes
        |--------------------------------------------------------------------------
        */
        Route::get(
            '/common-codes',
            [Commoncodescontroller::class,'commoncodes']
        );

        Route::post(
            '/common-codes-submit',
            [Commoncodescontroller::class,'submitForm']
        );

        /*
        |--------------------------------------------------------------------------
        | Media Library Routes
        |--------------------------------------------------------------------------
        */
        Route::get(
            '/media-gallery',
            [Mediagallerycontroller::class,'mediagallery']
        );

        Route::post(
            '/media-gallery-submit',
            [Mediagallerycontroller::class,'submitForm']
        );

        Route::get(
            '/media-gallery-data',
            [Mediagallerycontroller::class, 'mediagalleryData']
        );

        Route::delete(
            '/media-gallery/delete/{id}',
            [Mediagallerycontroller::class, 'deletemediagallery']
        );

        Route::post(
            'media-gallery/delete-image',
            [Mediagallerycontroller::class, 'deleteImage']
        );

        Route::get(
            '/media-gallery/edit/{id}',
            [Mediagallerycontroller::class, 'editmediagallery']
        );

        /*
        |--------------------------------------------------------------------------
        | Profile Settings Routes
        |--------------------------------------------------------------------------
        */
        Route::get(
            '/profile-settings',
            [AuthController::class,'profilesettings']
        );

        Route::post(
            '/profile-settings-submit',
            [AuthController::class,'submitForm']
        );

        Route::post(
            'profile-settings/delete-image',
            [AuthController::class, 'deleteImage']
        );

        /*
        |--------------------------------------------------------------------------
        | SEO Routes
        |--------------------------------------------------------------------------
        */
        Route::get( '/seo-files', [SeoFilesController::class,'index'] );
        Route::post( '/seo-files-upload', [SeoFilesController::class,'upload'] );
        Route::post( '/seo-files-delete', [SeoFilesController::class,'delete'] );

    });

});