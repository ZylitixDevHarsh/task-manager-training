@include('layouts.head')
    <body class="tooltips">
        <div class="container">
            <div class="logo-brand header sidebar rows">
                <div class="logo">
                    <h1><a href="/">{{config('config.application_name')}}</a></h1>
                </div>
            </div>

            
            {{-- Sidebar --}}
            <div class="left side-menu" id="sidebar">
                @include('layouts.sidebar')
            </div>
        
            <div class="right content-page" id="content">

                @include('layouts.header')

                <div class="body content rows scroll-y">

                    @yield('breadcrumb')

                    @include('global.message')
                    
                    @yield('content')
                    
                     <link rel="Stylesheet" href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8.15/themes/base/jquery-ui.css" />

                    @include('layouts.footer')

                </div>

            </div>
        <img id="loading-img" src="/assets/img/loading.gif" />

        <div class="overlay"></div>
        <div class="modal fade-scale" id="myModal" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                </div>
            </div>
        </div>

    </div>
    
    @push('push_scripts')
   
    <script type="text/javascript">

        $(function(){
              $(".timerbtn").hide();
              $("#tax-task-stop").hide();
              $("a[data-href='/timer-start']").show();
              /*$("#tax-task-stop").click(function(){
                  $("#t").timer('reset');
                  $("#t").html('00:00');
                  $("#tname").html('');
                  $(".timerbtn").hide();
                  $("a[data-href='/timer-start']").show();
                  $("a.timerbtn_line").show();
                  $("#t").removeClass("badge-important");
              });	*/							
  
              String.prototype.toHHMMSS = function () {
                  var sec_num = parseInt(this, 10); // don't forget the second param
                  var hours   = Math.floor(sec_num / 3600);
                  var minutes = Math.floor((sec_num - (hours * 3600)) / 60);
                  var seconds = sec_num - (hours * 3600) - (minutes * 60);
  
                  if (hours   < 10) {hours   = "0"+hours;}
                  if (minutes < 10) {minutes = "0"+minutes;}
                  if (seconds < 10) {seconds = "0"+seconds;}
                  if(hours>0){return hours+':'+minutes+':'+seconds;}
                  return minutes+':'+seconds;
              }
              
          });
          
      </script>
      
                  @if($runningHomeTask->seconds != 0)
                      <script type="text/javascript">
                      
                          $(function(){
                              var s = '{{ $runningHomeTask->seconds }}';
                              $("#t").timer({
                                              action: 'start', 
                                              seconds:s
                                            });
                              $(".timerbtn").hide();
                              $("#tax-task-stop").show();
                              $("#t").addClass("badge-important");
                          });
                      </script>	
                  @endif
       @endpush

    @include('layouts.foot')

    
    {{-- Sidebar toggle script --}}
    <script>
        document.getElementById('toggle-sidebar').addEventListener('click', function () {
        const sidebar = document.querySelector('.left.side-menu');
        const content = document.querySelector('.right.content-page');

        sidebar.classList.toggle('hidden');

        if (sidebar.classList.contains('hidden')) {
            content.style.left = '0';
        } else {
            content.style.left = '225px'; // Sidebar width
        }
    });
    </script>

    {{-- Optional: Add minimal CSS to support the toggle --}}
    <style>
        .left.side-menu.hidden {
        display: none;
        }
        .right.content-page {
            position: absolute;
            top: 0;
            left: 225px;
            right: 0;
            overflow: hidden;
            transition: left 0.3s ease;
        }
    </style>
</body>
