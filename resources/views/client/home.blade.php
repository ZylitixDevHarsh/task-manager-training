@extends('client.layouts.app')

@section('content')
<div class="container">
   <div class="row">
      <div class="col-md-6">
         <div class="row">
            <div class="col-sm-6 col-xs-6">
               <div class="box-info">
                  <div class="icon-box">
                     <span class="fa-stack">
                     <i class="fa fa-circle fa-stack-2x info"></i>
                     <i class="fa fa-tasks fa-stack-1x fa-inverse"></i>
                     </span>
                  </div>
                  <div class="text-box">
                     <h3>40</h3>
                     <p>Total Task</p>
                  </div>
                  <div class="clear"></div>
               </div>
            </div>
            <div class="col-sm-6 col-xs-6">
               <div class="box-info">
                  <div class="icon-box">
                     <span class="fa-stack">
                     <i class="fa fa-circle fa-stack-2x warning"></i>
                     <i class="fa fa-battery-half fa-stack-1x fa-inverse"></i>
                     </span>
                  </div>
                  <div class="text-box">
                     <h3> 13</h3>
                     <p>Pending Task</p>
                  </div>
                  <div class="clear"></div>
               </div>
            </div>
            <div class="col-sm-6 col-xs-6">
               <div class="box-info">
                  <div class="icon-box">
                     <span class="fa-stack">
                     <i class="fa fa-circle fa-stack-2x danger"></i>
                     <i class="fa fa-fire fa-stack-1x fa-inverse"></i>
                     </span>
                  </div>
                  <div class="text-box">
                     <h3>
                        10
                     </h3>
                     <p>Overdue Task</p>
                  </div>
                  <div class="clear"></div>
               </div>
            </div>
            <div class="col-sm-6 col-xs-6">
               <div class="box-info">
                  <div class="icon-box">
                     <span class="fa-stack">
                     <i class="fa fa-circle fa-stack-2x success"></i>
                     <i class="fa fa-battery-full fa-stack-1x fa-inverse"></i>
                     </span>
                  </div>
                  <div class="text-box">
                     <h3> 27</h3>
                     <p>Complete Task</p>
                  </div>
                  <div class="clear"></div>
               </div>
            </div>
            <div class="col-sm-6 col-xs-6">
               <div class="box-info">
                  <div class="icon-box">
                     <span class="fa-stack">
                     <i class="fa fa-circle fa-stack-2x warning"></i>
                     <i class="fa fa-user-plus fa-stack-1x fa-inverse"></i>
                     </span>
                  </div>
                  <div class="text-box">
                     <h3>0</h3>
                     <p>Unassigned Task</p>
                  </div>
                  <div class="clear"></div>
               </div>
            </div>
            <div class="col-sm-6 col-xs-6">
               <div class="box-info">
                  <div class="icon-box">
                     <span class="fa-stack">
                     <i class="fa fa-circle fa-stack-2x info"></i>
                     <i class="fa fa-user fa-stack-1x fa-inverse"></i>
                     </span>
                  </div>
                  <div class="text-box">
                     <h3>0</h3>
                     <p>Owned Task</p>
                  </div>
                  <div class="clear"></div>
               </div>
            </div>
         </div>
      </div>
      <div class="col-md-6">
         <div class="box-info">
            <h2><strong>Top</strong> Rating</h2>

         </div>
      </div>
   </div>
</div>   
@endsection
