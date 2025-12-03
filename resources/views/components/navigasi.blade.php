<div>
    @props(['page_title' => ' Dashboard'])
    <button class="btn btn-primary d-md-none menu-toggle">☰</button>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">{{ $page_title ?? 'Dashboard' }}</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group mr-2">
                <button type="button" class="btn btn-sm btn-outline-secondary"> <i
                        class="fas fa-user mr-2"></i>{{ Auth::user()->nama }}</button>
            </div>
            <div class="btn-group">
                <a href="{{ route('logout') }}" class="btn btn-sm btn-outline-secondary">Logout</a>
            </div>
        </div>
    </div>

</div>
