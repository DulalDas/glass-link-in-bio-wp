(function(){
 document.querySelectorAll('.ddgb').forEach(function(root){
  var url=root.getAttribute('data-url')||location.href;
  var modeBtn=root.querySelector('.ddgb-mode');
  if(modeBtn)modeBtn.addEventListener('click',function(){
    var dark=root.classList.contains('ddg-dark')||(root.classList.contains('ddg-auto')&&window.matchMedia('(prefers-color-scheme: dark)').matches);
    root.classList.remove('ddg-auto','ddg-dark','ddg-light');root.classList.add(dark?'ddg-light':'ddg-dark');
  });
  var qb=root.querySelector('.ddgb-qrbtn'),box=root.querySelector('.ddgb-qr');
  if(qb&&box)qb.addEventListener('click',function(){
    var open=box.hasAttribute('hidden');
    if(open&&!box.firstChild&&window.qrcode){var q=qrcode(0,'M');q.addData(url);q.make();box.innerHTML=q.createSvgTag({cellSize:4,margin:0,scalable:true});}
    if(open)box.removeAttribute('hidden');else box.setAttribute('hidden','');
    qb.setAttribute('aria-expanded',open?'true':'false');
  });
  var cb=root.querySelector('.ddgb-copy');
  if(cb)cb.addEventListener('click',function(){
    var done=function(){var t=cb.textContent;cb.textContent='Copied';setTimeout(function(){cb.textContent=t;},1500);};
    if(navigator.clipboard)navigator.clipboard.writeText(url).then(done);else{var i=document.createElement('input');i.value=url;document.body.appendChild(i);i.select();document.execCommand('copy');i.remove();done();}
  });
 });
})();
