
<div class="content"
     style="padding: 3.5vw 0.75vw;
               box-sizing: border-box;">
    <div class="head"
         style="font-size: 20px;
                font-weight: bold;">
        <a
                style="
                  text-decoration: none;
                  cursor: pointer;
                  color: black;" href="{{url($news->url)}}"> {{$news->title}}</a>
    </div>
    @if(\Carbon\Carbon::createFromFormat('Y-m-d H:i:s',$news->published_at )->toDateString()==carbon\carbon::today()->toDateString())
        <div style="
                     font-size: 12px;
                     color: #f4551d;" class="date" >Today</div>
    @elseif(\Carbon\Carbon::createFromFormat('Y-m-d H:i:s',$news->published_at )->toDateString()==carbon\carbon::yesterday()->toDateString())
        <div class="date"  style="
                                  font-size: 12px;
                                  color: #f4551d;">Yesterday</div>
    @else
        <div class="date" style="
                                 font-size: 12px;
                                 color: #f4551d;">
            {{\Carbon\Carbon::createFromFormat('Y-m-d H:i:s',$news->published_at )->toFormattedDateString()}}
        </div>
    @endif
    <a href="{{url($news->url)}}"
       style="text-decoration: none;
              cursor: pointer;
              color: black;">
        <img style="  border-radius: 2px;
                         width: 100%;
                         padding: 20px 0;"
             src="{{url($news->photo->url)}}" /></a>

    <div style="font-size: 17px;
         text-align: justify;
         direction: ltr;
             margin-bottom: 20px;">{{$news->description}}</div>
    <a class="date"
       style="text-decoration: none;
             cursor: pointer;
             color: black;" href="{{url($news->url)}}">read more</a>
    <div style="color: gray;
                float:right;
                margin-top: 20px;">To unsubscribe you can<a    style="text-decoration: none;
                                                                        cursor: pointer;
                                                                        color: black;" href="{{$unsubscribe_url}}"> click here</a></div>
</div>
