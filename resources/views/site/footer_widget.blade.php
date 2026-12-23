<div class="row">
    <div class="col-lg-6 col-sm-12 col-12"> 
        <div class="fw-rpost footer-widget">
            <h4 class="title" style="margin-bottom:-20px;"><span class="text-uppercase text-white">News Subscription</span></h4>
            <p class="text-white mt-5">Subscribe to our newsletter to get all our news in your inbox</p>
            {!!Form::open(array('route'=>'web-subscribes','id'=>'calf','method'=>'POST','enctype'=>'multipart/form-data'))!!}
            <div class="row"> 
              <div class="col-md-8 col-sm-6 mt-1">
                 <input type="email" autocomplete="off" placeholder="Enter your email address" name="email" required style="width:290px; height:40px;">
              </div> 
            </div>
            <div class="col-md-2 col-sm-6 mt-3" style="margin-left:-12px;">
                <button type="submit" class="btn btn-md btn-danger rounded-top rounded-bottom">SUBSCRIBE</button>
            </div>
           {!!Form::close()!!} 
    </div>
        
        <!-- LightWidget WIDGET -->
        <div class="fw-insta footer-widget">
            <h4 class="title">Instagram Feed</h4>
            
            
            
           <!-- LightWidget WIDGET --> <script src="https://cdn.lightwidget.com/widgets/lightwidget.js"></script> <iframe title="Instagram Feed" src="https://cdn.lightwidget.com/widgets/c39bdd24fd4754f596a5480552889a69.html" scrolling="no" allowtransparency="true" class="lightwidget-widget" style="width:100%;border:0;overflow:hidden;"></iframe>
            </div> 
        
    </div>
    
    
    
    
   
    <div class="col-lg-6 col-sm-12 col-12">
        <div class="fw-rpost footer-widget">
            <h4 class="title">Recent Posts</h4>

            <iframe title="eduaid Facebook" src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Feduaid.au&tabs=timeline&width=250&height=470&small_header=true&adapt_container_width=true&hide_cover=true&show_facepile=true&appId=758664680863917" width="100%" height="500" style="border:none;overflow:hidden" scrolling="no" frameborder="0" allowTransparency="true" allow="encrypted-media"></iframe>
        </div>
    </div>
    
</div>
<!-- Load Facebook SDK for JavaScript -->
<!--<div id="fb-root"></div>
<script>
window.fbAsyncInit = function() {
  FB.init({
    xfbml            : true,
    version          : 'v5.0'
  });
};

(function(d, s, id) {
  var js, fjs = d.getElementsByTagName(s)[0];
  if (d.getElementById(id)) return;
  js = d.createElement(s); js.id = id;
  js.src = 'https://connect.facebook.net/en_US/sdk/xfbml.customerchat.js';
  fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));</script>

<!-- Your customer chat code -->
<!--<div class="fb-customerchat"
  attribution=install_email
  page_id="659155770929481"
  theme_color="#0084ff">
</div>-->