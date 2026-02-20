(function(){
if(document.readyState==='loading'){document.addEventListener('DOMContentLoaded',init)}else{init()}
var modal,modalImg,modalCaption,modalCounter,modalPrev,modalNext,modalClose,overlay;
var currentImages=[],currentIndex=0,touchStartX=0;

function init(){
    crearModal();
    var galleries=document.querySelectorAll('.wp-block-gallery');
    galleries.forEach(function(gallery){
        var imgs=gallery.querySelectorAll('img');
        var urls=[];
        imgs.forEach(function(img){
            var link=img.closest('a');
            var url=link?link.getAttribute('href'):img.getAttribute('src');
            if(url&&urls.indexOf(url)===-1){
                urls.push({
                    url:url,
                    caption:img.getAttribute('alt')||''
                });
            }
        });
        if(urls.length>1){
            imgs.forEach(function(img,idx){
                img.addEventListener('click',function(e){
                    e.preventDefault();
                    e.stopPropagation();
                    currentImages=urls;
                    currentIndex=idx;
                    abrirModal();
                });
            });
        }
    });
    document.addEventListener('keydown',function(e){
        if(!modal.classList.contains('activo'))return;
        if(e.key==='Escape')cerrarModal();
        if(e.key==='ArrowLeft')navegar('prev');
        if(e.key==='ArrowRight')navegar('next');
    });
}

function crearModal(){
    modal=document.createElement('div');
    modal.id='gml-modal';
    modal.className='gml-modal';
    modal.innerHTML='<div class="gml-modal-overlay"></div>'+
        '<div class="gml-modal-content">'+
        '<button class="gml-modal-close">&times;</button>'+
        '<button class="gml-modal-prev">&#10094;</button>'+
        '<button class="gml-modal-next">&#10095;</button>'+
        '<div class="gml-modal-image-container">'+
        '<img class="gml-modal-image" src="" alt="">'+
        '</div>'+
        '<div class="gml-modal-caption"></div>'+
        '<div class="gml-modal-counter"></div>'+
        '</div>';
    document.body.appendChild(modal);
    
    modalImg=modal.querySelector('.gml-modal-image');
    modalCaption=modal.querySelector('.gml-modal-caption');
    modalCounter=modal.querySelector('.gml-modal-counter');
    modalPrev=modal.querySelector('.gml-modal-prev');
    modalNext=modal.querySelector('.gml-modal-next');
    modalClose=modal.querySelector('.gml-modal-close');
    overlay=modal.querySelector('.gml-modal-overlay');
    
    modalClose.addEventListener('click',cerrarModal);
    overlay.addEventListener('click',cerrarModal);
    modalPrev.addEventListener('click',function(){navegar('prev');});
    modalNext.addEventListener('click',function(){navegar('next');});
    
    modal.addEventListener('touchstart',function(e){
        touchStartX=e.changedTouches[0].screenX;
    });
    modal.addEventListener('touchend',function(e){
        var diff=e.changedTouches[0].screenX-touchStartX;
        if(Math.abs(diff)>50){
            navegar(diff>0?'prev':'next');
        }
    });
}

function abrirModal(){
    mostrarImagen();
    modal.classList.add('activo');
    modal.style.display='block';
    document.body.style.overflow='hidden';
}

function cerrarModal(){
    modal.classList.remove('activo');
    modal.style.display='none';
    document.body.style.overflow='';
}

function navegar(dir){
    if(currentImages.length<=1)return;
    if(dir==='next'){
        currentIndex=(currentIndex+1)%currentImages.length;
    }else{
        currentIndex=(currentIndex-1+currentImages.length)%currentImages.length;
    }
    mostrarImagen();
}

function mostrarImagen(){
    var img=currentImages[currentIndex];
    modalImg.src=img.url;
    modalCaption.textContent=img.caption;
    if(currentImages.length>1){
        modalPrev.style.display='block';
        modalNext.style.display='block';
        modalCounter.textContent=(currentIndex+1)+'/'+currentImages.length;
        modalCounter.style.display='block';
    }else{
        modalPrev.style.display='none';
        modalNext.style.display='none';
        modalCounter.style.display='none';
    }
}
})();
