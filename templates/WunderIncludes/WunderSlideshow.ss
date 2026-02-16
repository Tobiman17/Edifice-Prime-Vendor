<% require css('noiratelier/edificeprime:javascript/vendor/swiper/swiper-bundle.min.css') %>
<% require css('noiratelier/edificeprime:css/WunderSlideshow.css') %>
<% require javascript('noiratelier/edificeprime:javascript/vendor/swiper/swiper-bundle.min.js') %>

<div class="swiper" id="wunder-slideshow-{$ID}">
    <div class="swiper-wrapper">
        <% loop $WunderSlideshowItems.sort('SortOrder ASC') %>
            <div class="swiper-slide">
                <img src="$Img.ScaleMaxWidth(2000).Link" alt="">
                <div class="swiper-text">
                    <div class="swiper-title">$Title</div>
                    <div>$Description</div>
                </div>
            </div>
        <% end_loop %>
    </div>
    <div class="swiper-pagination" id="swiper-pagination-{$ID}"></div>
</div>

<script>
    let swiper = new Swiper("#wunder-slideshow-{$ID}", {
        pagination: {
            el: "#swiper-pagination-{$ID}",
            dynamicBullets: true,
        },
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },
    });
</script>
