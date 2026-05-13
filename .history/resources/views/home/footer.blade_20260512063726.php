  <section class="info_section  layout_padding2-top">
    <div class="social_container">
      <div class="social_box">
        <a href="">
          <i class="fa fa-facebook" aria-hidden="true"></i>
        </a>
        <a href="">
          <i class="fa fa-twitter" aria-hidden="true"></i>
        </a>
        <a href="">
          <i class="fa fa-instagram" aria-hidden="true"></i>
        </a>
        <a href="">
          <i class="fa fa-youtube" aria-hidden="true"></i>
        </a>
      </div>
    </div>
    <div class="info_container ">
      <div class="container">
        <div class="row">
          <div class="col-md-6 col-lg-3">
            <h6>
              ABOUT US
            </h6>
            <p>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed doLorem ipsum dolor sit amet, consectetur adipiscing elit, sed doLorem ipsum dolor sit amet,
            </p>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="info_form ">
              <h5>
                Newsletter
              </h5>
              <form action="#">
                <input type="email" placeholder="Enter your email">
                <button>
                  Subscribe
                </button>
              </form>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <h6>
              NEED HELP
            </h6>
            <p>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed doLorem ipsum dolor sit amet, consectetur adipiscing elit, sed doLorem ipsum dolor sit amet,
            </p>
          </div>
          <div class="col-md-6 col-lg-3">
            <h6>
              CONTACT US
            </h6>
            <div class="info_link-box">
              <a href="">
                <i class="fa fa-map-marker" aria-hidden="true"></i>
                <span> Gb road 123 london Uk </span>
              </a>
              <a href="">
                <i class="fa fa-phone" aria-hidden="true"></i>
                <span>+01 12345678901</span>
              </a>
              <a href="">
                <i class="fa fa-envelope" aria-hidden="true"></i>
                <span> demo@gmail.com</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- footer section -->
    <footer class=" footer_section">
      <div class="container">
        <p>
          &copy; <span id="displayYear"></span> All Rights Reserved By
          <a href="https://html.design/">Web Tech Knowledge</a>
        </p>
      </div>
    </footer>
    <!-- footer section -->

  </section>

  <!-- end info section -->

<script>
    setTimeout(function(){
        let alert = document.querySelector('.alert');
        if(alert){
            alert.style.display = 'none';
        }
    },5000);
</script>
mene laravel ecommerce project banaya h ab muje uska data static krna h api se
mere project me controller files ye hi to ky kru jisse phle kiye project pr effect bhi na pde
404 error
 php artisan route:list

  GET|HEAD  / ............................................ HomeController@home
  GET|HEAD  add_cart/{id} ............................ HomeController@add_cart
  POST      add_category ........................ AdminController@add_category
  GET|HEAD  add_product .......................... AdminController@add_product
  GET|HEAD  admin/dashboard ............................. HomeController@index
  GET|HEAD  confirm-password password.confirm › Auth\ConfirmablePasswordContr…
  POST      confirm-password ........ Auth\ConfirmablePasswordController@store
  POST      confirm_order ....................... HomeController@confirm_order
  GET|HEAD  contact ................................... HomeController@contact
  GET|HEAD  dashboard .................. dashboard › HomeController@login_home
  GET|HEAD  delete_cart/{id} ...................... HomeController@delete_cart
  GET|HEAD  delete_category/{id} ............. AdminController@delete_category
  GET|HEAD  delete_product/{id} ............... AdminController@delete_product
  GET|HEAD  delivered/{id} ...................
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        $middleware->alias([
            'admin' => \App\Http\Middleware\Admin::class,

        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
use App\Http\Controllers\Api\ProductController;

Route::get('/products', [ProductController::class, 'index']);

ye hi krna h api route me isme 404 error aa rhoh

  GET|HEAD  / ............................................ HomeController@home
  GET|HEAD  add_cart/{id} ............................ HomeController@add_cart
  POST      add_category ........................ AdminController@add_category
  GET|HEAD  add_product .......................... AdminController@add_product
  GET|HEAD  admin/dashboard ............................. HomeController@index
  GET|HEAD  api/products ......................... Api\ProductController@index
  GET|HEAD  confirm-password password.confirm › Auth\ConfirmablePasswordContr…
  POST      confirm-password ........ Auth\ConfirmablePasswordController@store
  POST      confirm_order ....................... HomeController@confirm_order
  GET|HEAD  contact ................................... HomeController@contact
  GET|HEAD  dashboard ......
[{"id":1,"title":"White T-shirt","description":"White T-shirtWhite T-shirtWhite T-shirtWhite T-shirtWhite T-shirtWhite T-shirtWhite T-shirt","image":"1777684491.jpg","price":"499","category":"Men","quantity":"55","created_at":"2026-05-02T01:14:51.000000Z","updated_at":"2026-05-02T01:14:51.000000Z"},{"id":2,"title":"Saree","description":"Saree Saree Saree   Saree Saree Saree Saree Saree Saree Saree Saree Saree","image":"1777684731.webp","price":"999","category":"Women","quantity":"100","created_at":"2026-05-02T01:18:51.000000Z","updated_at":"2026-05-02T01:18:51.000000Z"},{"id":4,"title":"Cattle","description":"CattleCattleCattleCattleCattleCattle","image":"1777700704.webp","price":"1499","category":"Electronic","quantity":"20","created_at":"2026-05-02T01:48:41.000000Z","updated_at":"2026-05-02T05:45:04.000000Z"},{"id":5,"title":"Teddy","description":"TeddyTeddyTeddyTeddyTeddyTeddyTeddyTeddyTeddy","image":"1777686604.jpg","price":"1999","category":"Toys","quantity":"70","created_at":"2026-05-02T01:50:04.000000Z","updated_at":"2026-05-02T01:50:04.000000Z"},{"id":6,"title":"Chair","description":"ChairChairChairChairChairChairChairChairChairChairChair","image":"1777686719.webp","price":"4999","category":"Plastic","quantity":"100","created_at":"2026-05-02T01:51:59.000000Z","updated_at":"2026-05-02T01:51:59.000000Z"},{"id":7,"title":"Toys","description":"ToysToysToysToysToysToysToysToysToysToysToysToys","image":"1777686810.jpg","price":"2599","category":"Toys","quantity":"10","created_at":"2026-05-02T01:53:30.000000Z","updated_at":"2026-05-02T01:53:30.000000Z"},{"id":12,"title":"Bottle","description":"BottleBottleBottleBottleBottleBottleBottleBottleBottleBottleBottleBottleBottleBottle","image":"1777688853.jfif","price":"299","category":"Plastic","quantity":"120","created_at":"2026-05-02T02:27:33.000000Z","updated_at":"2026-05-02T02:27:33.000000Z"},{"id":13,"title":"Novel Book","description":"Novel BookNovel BookNovel BookNovel BookNovel BookNovel BookNovel Book","image":"1778115341.webp","price":"1499","category":"Book","quantity":"25","created_at":"2026-05-07T00:55:41.000000Z","updated_at":"2026-05-07T00:55:41.000000Z"}]
ye folders h konsi blade file me me code add kru
  <script src="{{asset('js/jquery-3.4.1.min.js')}}"></script>
  <script src="{{asset('js/bootstrap.js')}}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
  </script>
  <script src="{{asset('js/custom.js')}}"></script>
