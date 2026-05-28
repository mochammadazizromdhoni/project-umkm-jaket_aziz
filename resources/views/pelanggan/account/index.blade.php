<x-app-layout>
    <style>
        .my-account-wrapper { background-color: #000; color: #fff; min-height: 100vh; font-family: 'Inter', sans-serif; padding: 40px 20px; }
        .acc-container { max-width: 800px; margin: 0 auto; }
        .acc-header { text-align: center; margin-bottom: 30px; font-size: 24px; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; }
        
        /* Box Promo/Login */
        .promo-box { background: #111; border: 1px solid #222; border-radius: 15px; padding: 30px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; flex-wrap: wrap; gap: 20px; }
        .promo-text h3 { font-size: 18px; margin-bottom: 5px; color: #fff; font-weight: 600; }
        .promo-text p { color: #888; font-size: 14px; margin: 0; }
        .promo-btns { display: flex; gap: 10px; }
        .btn-acc { padding: 10px 25px; border-radius: 8px; font-weight: 600; cursor: pointer; text-decoration: none; transition: 0.3s; font-size: 14px; }
        .btn-outline { border: 1px solid #fff; color: #fff; background: transparent; }
        .btn-white { background: #fff; color: #000; border: 1px solid #fff; }
        
        /* Tabs */
        .acc-tabs { display: flex; gap: 30px; border-bottom: 1px solid #222; margin-bottom: 40px; justify-content: center; }
        .tab-item { padding-bottom: 10px; color: #666; text-decoration: none; font-weight: 600; font-size: 16px; border-bottom: 2px solid transparent; }
        .tab-item.active { color: #fff; border-bottom: 2px solid #fff; }

        /* Empty State */
        .empty-state { text-align: center; padding: 60px 0; }
        .empty-state i { font-size: 50px; color: #333; margin-bottom: 20px; display: block; }
        .empty-state h4 { font-size: 20px; margin-bottom: 10px; color: #fff; }
        .empty-state p { color: #666; font-size: 14px; }
        
        /* Profile Header (If logged in) */
        .profile-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .btn-settings { padding: 5px 15px; border: 1px solid #333; border-radius: 20px; color: #888; font-size: 12px; text-decoration: none; }
    </style>

    <div class="my-account-wrapper">
        <div class="acc-container">
            
            @if(Auth::check())
                <div class="profile-header">
                    <h2 style="font-size: 28px; font-weight: 700;">Hi, {{ Auth::user()->name }}</h2>
                    <a href="#" class="btn-settings">Settings</a>
                </div>

                <div class="card" style="background: #111; border: 1px solid #222; border-radius: 15px; padding: 25px; margin-bottom: 30px;">
                    <h5 style="margin-bottom: 20px; font-weight: 600;"><i class="bi bi-ticket-perforated"></i> My Vouchers</h5>
                    <div style="text-align: center; color: #444; padding: 20px 0;">
                        <p style="margin: 0;">No vouchers available</p>
                        <small>You don't have any vouchers at the moment</small>
                    </div>
                </div>
            @else
                <div class="acc-header">My Account</div>

                <div class="promo-box">
                    <div class="promo-text">
                        <h3>Enjoy Special Discounts and Stay Connected</h3>
                        <p>Get access to exclusive discounts while keeping track of your orders.</p>
                    </div>
                    <div class="promo-btns">
                        <a href="{{ route('login') }}" class="btn-acc btn-outline">Login</a>
                        <a href="{{ route('register') }}" class="btn-acc btn-white">Signup</a>
                    </div>
                </div>
            @endif

            <div class="acc-tabs">
                <div class="tab-item active" onclick="switchTab(event, 'orders')">Orders</div>
                <div class="tab-item" onclick="switchTab(event, 'wishlist')">Wishlist</div>
            </div>

            <div class="tab-content" style="background: #080808; border: 1px solid #111; border-top: none; padding: 60px 20px; text-align: center; border-radius: 0 0 8px 8px;">
                
                <div id="orders" class="content-pane active">
                    <div style="margin-bottom: 20px;">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#222" stroke-width="1.5">
                            <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"></path>
                        </svg>
                    </div>
                    <h4 style="color: #fff; font-size: 16px;">No Orders Found</h4>
                    <p style="color: #444; font-size: 13px;">@if(Auth::check()) You haven't placed any orders yet. @else Please login to see your orders. @endif</p>
                </div>

                <div id="wishlist" class="content-pane" style="display: none;">
                    <div style="margin-bottom: 20px;">
                        <i class="bi bi-heart" style="font-size: 30px; color: #222;"></i>
                    </div>
                    <h4 style="color: #fff; font-size: 16px;">Your Wishlist is Empty</h4>
                    <p style="color: #444; font-size: 13px;">@if(Auth::check()) Save items you like to see them here. @else Please login to see your wishlist. @endif</p>
                </div>
            </div>
            <script>
    function switchTab(evt, tabName) {
        var i, content, tabs;
        
        // Sembunyikan semua konten
        content = document.getElementsByClassName("content-pane");
        for (i = 0; i < content.length; i++) {
            content[i].style.display = "none";
        }

        // Matikan status active di semua tab
        tabs = document.getElementsByClassName("tab-item");
        for (i = 0; i < tabs.length; i++) {
            tabs[i].className = tabs[i].className.replace(" active", "");
        }

        // Tampilkan konten yang dipilih dan nyalakan tabnya
        document.getElementById(tabName).style.display = "block";
        evt.currentTarget.className += " active";
    }
</script>
</x-app-layout>