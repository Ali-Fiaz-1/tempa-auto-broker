@php $biz = config('broker.business'); @endphp
<footer class="site-footer">
    <div class="shell">
        <div class="footer-top">
            <div>
                <a href="{{ route('home') }}" class="brand" style="margin-bottom:16px">
                    <span class="brand__mark" aria-hidden="true"><x-icon name="car" :size="22" /></span>
                    <span class="brand__name">Tempa <b>Autos</b></span>
                </a>
                <p class="muted" style="max-width:36ch">
                    One curated automotive platform. Discover vehicles, start an inquiry, and our team
                    handles sourcing, financing and delivery across {{ $biz['service_area'] }}.
                </p>
                <div class="footer-social">
                    <a href="#" aria-label="Instagram"><x-icon name="spark" :size="15" /></a>
                    <a href="#" aria-label="Facebook"><x-icon name="chat" :size="15" /></a>
                    <a href="#" aria-label="LinkedIn"><x-icon name="shield" :size="15" /></a>
                </div>
            </div>

            <div>
                <h4>Quick Link</h4>
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('inventory.index') }}">Inventory</a></li>
                    <li><a href="{{ route('how-it-works') }}">How It Works</a></li>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>

            <div>
                <h4>Services</h4>
                <ul>
                    @foreach(config('broker.services') as $slug => $service)
                        <li><a href="{{ route('services.show', $slug) }}">{{ $service['title'] }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h4>Get In Touch</h4>
                <ul>
                    <li><a href="{{ $biz['phone_href'] }}">{{ $biz['phone'] }}</a></li>
                    <li><a href="mailto:{{ $biz['email'] }}">{{ $biz['email'] }}</a></li>
                    <li>{{ $biz['address'] }}</li>
                    <li>Support {{ $biz['hours'] }}</li>
                    <li><a href="{{ route('login') }}">Dealer Login</a></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <span>Copyright &copy; {{ date('Y') }} {{ $biz['name'] }}. All Rights Reserved.</span>
            <span>Serving {{ $biz['service_area'] }}</span>
        </div>
    </div>
</footer>
