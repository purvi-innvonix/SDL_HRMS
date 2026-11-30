//contex menu js for password listing page
var copy_context = null;
var res = null;
$(function() {
    $.contextMenu({
        selector: '.context-menu-one', 
        callback: function(key, options) {
            var m = "clicked: " + key;
            //window.console && console.log(m) || alert(m); 
            //get closet url
            if(key == "open_url_new_tab"){//for url open in new tab
            	var send_url = $.trim($(this).closest('tr').find('.url').text());
                open_url_new_tab(send_url);

            }else if(key == "copy_username"){//for username
            	var get_username = $.trim($(this).closest('tr').find('.uname').text());
            	var data_type = $.trim($(this).closest('tr').find('.uname').attr('data-type'));
                var text_id =  $(this).closest('.context-menu-one').find('.pass-copy-val').attr('data-id');
            	copy_text(get_username, data_type, text_id);

            }else if(key == "copy_password"){//for password
                waitingDialog.show('Please Wait...');
            	var pass_id = $.trim($(this).closest('tr').find('.pass-copy-val').attr('data-id'));
            	var data_type = $.trim($(this).closest('tr').find('.pass-copy-val').attr('data-type'));
                var text_id =  $(this).closest('.context-menu-one').find('.pass-copy-val').attr('data-id');
            	var password_value = null;

            	var res = $.ajax({
				    url: get_password_value,
				    type: "POST",
				    async: false,
              		cache: false,
              		data: {password_id:pass_id},
              		beforeSend: function () {
	                   waitingDialog.show('Please Wait...');
	              	},
				    success: function (returnData) {
                        waitingDialog.hide();
				    	if (returnData.is_success && returnData.response) {
		                  password_value = $.trim(returnData.response.password);
		                }else{
		                  show_stack('error','returnData.msg_string');
		                  return false;
		                }
				    },
				    error: function (err) {
                        waitingDialog.hide();
				        // console.log(err);
				    },
				    complete: function () {
				        waitingDialog.hide();
				    }
				}).password_value;
				copy_text(password_value, data_type, text_id);
				return res;

            }else if(key == "copy_uri"){//copy url
            	var get_url = $.trim($(this).closest('tr').find('.url').text());
            	var data_type = $.trim($(this).closest('tr').find('.url').attr('data-type'));
                var text_id =  $(this).closest('.context-menu-one').find('.pass-copy-val').attr('data-id');
            	copy_text(get_url, data_type, text_id);

            }else if(key == "edit"){//open edit popup modal
            	$(this).closest('tr').find('.edit-pass-list').trigger("click");
            }else if(key == "share"){//Open share popup modal
            	$(this).closest('tr').find('.share-pass-list').trigger("click");
            }else if(key == "delete"){//open delete popup modal
            	$(this).closest('tr').find('.passlist_delete_btn').trigger("click");
            }
        },
        items: {
            "copy_username": {name: "Copy username"/*, icon: "copy"*/},
            //"copy_password": {name: "Copy password"/*, icon: "copy"*/},
            "copy_password": {name: "Copy password", /*icon: "edit",*/ 
                        disabled: function(){ 
                            var password_permission = $(this).closest('tr').find('.pa-c-v');
                            if(password_permission.length == 1){
                                return false;
                            }else{
                                return true; 
                            }
                        }
                    },
            "copy_uri": {name: "Copy URI"/*, icon: "copy"*/},
            "open_url_new_tab": {name: "Open URI in a new tab"/*, icon: "icon-share"*/},
            "sep1": "---------",
            "edit": {name: "Edit", /*icon: "edit",*/ 
            			disabled: function(){ 
            				var edit_permission = $(this).closest('tr').find('.edit-pass-list');
            				if(edit_permission.length == 1){
            					return false;
            				}else{
            					return true; 
            				}
            			}
        			},
            "share": {name: "Share", /*icon: "copy",*/
            			disabled: function(){ 
            				var share_permission = $(this).closest('tr').find('.share-pass-list');
            				if(share_permission.length == 1){
            					return false;
            				}else{
            					return true; 
            				}
            			}
        			 },
            "delete": {name: "Delete", /*icon: "delete",*/
            			disabled: function(){ 
            				var delete_permission = $(this).closest('tr').find('.passlist_delete_btn');
            				if(delete_permission.length == 1){
            					return false;
            				}else{
            					return true; 
            				}
            			}
        			  },
        }
    });

    $('body').on('click', '.context-menu-one', function(e) {
        //console.log('clicked', this);
        })    
});

//send url in new tab, open url in new tab
function open_url_new_tab(send_url){
	if(send_url){
    	window.open( send_url, "_blank");
	}else{
		show_stack('error','URI is not found');
	}
}

//common function for copy username, password, URI
function copy_text(text, text_type, text_id){
	var $temp = $('<input/>').attr({ type: 'text', value: text, name: 'temp_copy_text', id: 'temp_copy_text', class: 'temp_copy_text' });
    $("#all_user_list #pass_cpy_"+text_id).append($temp);
    $('#temp_copy_text').focus();
    $('#temp_copy_text').select();
    var successful = document.execCommand('copy');
    $('#temp_copy_text').remove();
      try {
        //var successful = document.execCommand('copy');
        if(successful && text) {
          show_stack('success',text_type+' Copied !');
          setTimeout(function() {
                $('.alert-styled-left').fadeOut('slow');
            }, 1000);
        }else{ 
          show_stack('error','Unable to copy !');
        } 
      } catch (err) {
          show_stack('error',err);
      }
}