 <aside class="sidebar-nav-wrapper">
      <div class="navbar-logo">
        <a href="index.html">
          <img src="{{asset('assets/images/logo/logo.png')}}" alt="logo" />
        </a>
      </div>
      <?php $menus = \App\Helpers\Menu::defaultMenu();?>
      <nav class="sidebar-nav">
        <ul>
          <?php $i = 1;?>
          @if(!empty($menus))
            @foreach($menus as $links)
                  <li class="nav-item nav-item-has-children">
                <a
                  href="{{$links['url']}}"
                  data-bs-toggle="collapse"
                  data-bs-target="#ddmenu_{{$i}}"
                  aria-controls="ddmenu_{{$i}}"
                  aria-expanded="false"
                  aria-label="Toggle navigation"
                >
                  
                  <span class="text">{{$links['label']}}</span>
                </a>
                @if($links['submenu'])
                  <ul id="ddmenu_{{$i}}" class="collapse hide dropdown-nav">
                    @foreach($links['submenu'] as $submenu)
                      <li>
                        <a href="{{$submenu['url']}}" class="active"> {{$submenu['label']}} </a>
                      </li>
                    @endforeach
                  </ul>
                @endif
              </li>
              <?php $i++;?>
            @endforeach
          @endif
        </ul>
      </nav>
     
    </aside>
    <div class="overlay"></div>