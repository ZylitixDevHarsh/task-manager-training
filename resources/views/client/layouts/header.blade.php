
            <div class="header content rows-content-header">
            
                <button class="button-menu-mobile show-sidebar">
                    <i class="fa fa-bars"></i>
                </button>
                
                <div class="navbar navbar-default" role="navigation">
                    <div class="container">
                        <div class="navbar-header">
                            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                                <i class="fa fa-angle-double-down"></i>
                            </button>
                        </div>
                        
                        <div class="navbar-collapse collapse">
                            <ul class="nav navbar-nav">
                            </ul>
                        
                            <ul class="nav navbar-nav navbar-right top-navbar">
                                <li class="dropdown">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">{{trans('messages.greeting')}}, 
                                    @if(Auth::guard('customclient')->check())
                                        <strong>{{Auth::guard('customclient')->user()->full_name}}</strong>
                                    @elseif(Auth::guard('web')->check()) 
                                        <strong>{{Auth::guard('web')->user()->full_name}}</strong>
                                    @endif       
                                         <i class="fa fa-chevron-down i-xs"></i></a>
                                    <ul class="dropdown-menu animated half flipInX">
                                        @if(Auth::guard('customclient')->check())
                                            <li><a href="#" data-href="/client-change-password" data-toggle="modal" data-target="#myModal"><i class="fa fa-key fa-fw"></i> {!! trans('messages.change').' '.trans('messages.password') !!}</a></li>
                                        @elseif(Auth::guard('web')->check()) 
                                            <li><a href="#" data-href="/change-password" data-toggle="modal" data-target="#myModal"><i class="fa fa-key fa-fw"></i> {!! trans('messages.change').' '.trans('messages.password') !!}</a></li>
                                        @endif  
                                        <li><a href="#" onclick="event.preventDefault();
                            document.getElementById('logout-form').submit();"><i class="fa fa-sign-out fa-fw"></i> {{trans('messages.logout')}}</a></li>
                                        
                                    </ul>
                                </li>

                            </ul>
                            

                        </div>
                    </div>
                </div>
            </div>
            @if(Auth::guard('customclient')->check())
                <form id="logout-form" action="/logout" method="POST" style="display: none;">
                    {{ csrf_field() }}
                </form>
            @elseif(Auth::guard('web')->check())
                <form id="logout-form" action="/initor/logout" method="POST" style="display: none;">
                    {{ csrf_field() }}
                </form>
            @endif
            