(function($){
 var root=$('#ddgb-admin');if(!root.length)return;
 var S=JSON.parse(root.attr('data-state'));S.links=S.links||[];S.socials=S.socials||[];
 var icons=DDGB.icons;
 function opts(sel){return icons.map(function(i){return '<option value="'+i+'"'+(i===sel?' selected':'')+'>'+i+'</option>';}).join('');}
 function sync(){$('#ddgb_json').val(JSON.stringify(S));}
 function bindSimple(){root.find('[data-k]').each(function(){var k=$(this).data('k'),$e=$(this);
  if($e.is(':checkbox'))$e.prop('checked',!!S[k]);else $e.val(S[k]||'');
  $e.on('input change',function(){S[k]=$e.is(':checkbox')?$e.prop('checked'):$e.val();sync();});});
  var set=function(){$('#ddgb-a-img').attr('src',S.avatar||'data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==');};set();
  $('#ddgb-a-pick').on('click',function(){var f=wp.media({title:'Avatar',multiple:false,library:{type:'image'}});f.on('select',function(){S.avatar=f.state().get('selection').first().toJSON().url;set();sync();});f.open();});
  $('#ddgb-a-clear').on('click',function(){S.avatar='';set();sync();});}
 function esc(v){return String(v==null?'':v).replace(/"/g,'&quot;').replace(/</g,'&lt;');}
 function drawLinks(){var box=$('#ddgb-links').empty();
  S.links.forEach(function(l,i){
   var el=$('<div class="ddgb-item" draggable="true"><span class="ddgb-handle" title="Drag">⋮⋮</span><input type="text" placeholder="Title" value="'+esc(l.title)+'"><input type="url" placeholder="https://" value="'+esc(l.url)+'"><select class="ic">'+opts(l.icon||'website')+'</select><span><button type="button" class="button-link-delete del">Delete</button></span><div class="more"><label style="margin:0"><input type="checkbox" class="on"'+(l.on?' checked':'')+'> Show</label><label style="margin:0">From <input type="date" class="from" value="'+esc(l.from)+'"></label><label style="margin:0">Until <input type="date" class="to" value="'+esc(l.to)+'"></label><label style="margin:0">Visible to <select class="vis"><option value="all">everyone</option><option value="in">logged-in only</option><option value="out">logged-out only</option></select></label></div></div>');
   el.toggleClass('is-off',!l.on);el.find('.vis').val(l.vis||'all');
   var inp=el.find('input[type=text],input[type=url]');
   inp.eq(0).on('input',function(){l.title=this.value;sync();});inp.eq(1).on('input',function(){l.url=this.value;sync();});
   el.find('.ic').on('change',function(){l.icon=this.value;sync();});
   el.find('.on').on('change',function(){l.on=this.checked;el.toggleClass('is-off',!l.on);sync();});
   el.find('.from').on('change',function(){l.from=this.value;sync();});el.find('.to').on('change',function(){l.to=this.value;sync();});
   el.find('.vis').on('change',function(){l.vis=this.value;sync();});
   el.find('.del').on('click',function(){S.links.splice(i,1);drawLinks();sync();});
   el.on('dragstart',function(e){e.originalEvent.dataTransfer.setData('text/plain',i);el.addClass('dragging');});
   el.on('dragend',function(){el.removeClass('dragging');});
   el.on('dragover',function(e){e.preventDefault();});
   el.on('drop',function(e){e.preventDefault();var from=parseInt(e.originalEvent.dataTransfer.getData('text/plain'),10);if(isNaN(from)||from===i)return;var m=S.links.splice(from,1)[0];S.links.splice(i,0,m);drawLinks();sync();});
   box.append(el);});}
 function drawSocials(){var box=$('#ddgb-socials').empty();
  S.socials.forEach(function(s,i){var el=$('<div class="ddgb-item ddgb-soc"><select>'+opts(s.type)+'</select><input type="url" placeholder="https://" value="'+esc(s.url)+'"><button type="button" class="button-link-delete">Delete</button></div>');
   el.find('select').on('change',function(){s.type=this.value;sync();});el.find('input').on('input',function(){s.url=this.value;sync();});
   el.find('button').on('click',function(){S.socials.splice(i,1);drawSocials();sync();});box.append(el);});}
 $('#ddgb-add-link').on('click',function(){S.links.push({title:'',url:'',icon:'website',on:true,from:'',to:'',vis:'all'});drawLinks();sync();});
 $('#ddgb-add-social').on('click',function(){S.socials.push({type:'instagram',url:''});drawSocials();sync();});
 bindSimple();drawLinks();drawSocials();sync();
 $('#post').on('submit',sync);
})(jQuery);
