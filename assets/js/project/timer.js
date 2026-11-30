var h=0;
var m=0;
var s=0;

//timer run on specific time
// function set_timer_val(t_h, t_m, t_s){
//    h=t_h.replace(/^0+/, ''); console.log("gh :", h);
//    m=t_m.replace(/^0+/, ''); console.log("gm :", m);
//    s=t_s.replace(/^0+/, ''); console.log("gs :", s);
// }

function to_start(){
    var t_h = $('#timesheet-start-form #t_h').data("t");
    var t_m = $('#timesheet-start-form #t_m').data("t");
    var t_s = $('#timesheet-start-form #t_s').data("t");
    var t_s = $('#timesheet-start-form #t_s').data("t");
    
    if(t_h){
       var g_h = parseInt(t_h, 10);
       h = g_h;
    }
    if(t_m){
       var g_m = parseInt(t_m, 10);
        m = g_m;
    }
    if(t_s){
       var g_s = parseInt(t_s, 10);
        s = g_s;
    }

    var get_id = $('#timesheet-start-form .timer-btn').attr('id');
    switch(get_id){
        case  'stop-timer':
            window.clearInterval(tm); // stop the timer 
            add_start_button();
            break;
        case  'start-timer':
            tm=window.setInterval('disp()',1000);
            add_stop_button();
            break;
    }
}

function disp(){
    // Format the output by adding 0 if it is single digit //
    if(s<10){
        var s1='0' + s;
    }else{
        var s1=s;
    }

    if(m<10){
        var m1='0' + m;
    }else{
        var m1=m;
    }
    if(h<10){
        var h1='0' + h;
    }else{
        var h1=h;
    }
    // Display the output //
    str= h1 + ':' + m1 +':' + s1 ;
    document.getElementById('timer_show').innerHTML=str;
    // Calculate the stop watch // 
    if(s<59){ 
        s=s+1;
    }else{
        s=0;
        m=m+1;
        if(m==60){
            m=0;
            h=h+1;
        } // end if  m ==60
    }// end if else s < 59
    // end of calculation for next display
}

//add stop button and remove start button
function add_stop_button(){
    var button_ele = $("#timesheet-start-form :submit");
    button_ele.text('STOP');
    button_ele.removeClass('btn btn-primary timer-btn');
    button_ele.addClass('btn btn-danger timer-btn stop-btn');
    button_ele.attr("name","stop-timer");
    button_ele.attr("id","stop-timer");
    //$(".timer-display-div").attr("id","timer-display-div");
}

//Add start button and remove stop button
function add_start_button(){
    var button_ele = $("#timesheet-start-form :submit");
    button_ele.text('START');
    button_ele.removeClass('btn btn-danger timer-btn stop-btn');
    button_ele.addClass('btn btn-primary timer-btn');
    button_ele.attr("name","start-timer");
    button_ele.attr("id","start-timer");
    //$(".timer-display-div").removeAttr('id');
}