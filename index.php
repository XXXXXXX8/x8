
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>新年倒计时</title>
<!-- 樱花js↘ -->
<style>
    body {
      background-color: #f0f0f0;
      overflow: hidden;
    }
 
    .sakura {
      position: absolute;
      top: -10px;
      z-index: 1;
      pointer-events: none;
      animation: fall linear infinite;
    }
 
    @keyframes fall {
      0% {
        transform: translateY(-10%);
      }
      100% {
        transform: translateY(118vh);
      }
    }
  </style>
  
<!-- 樱花js↗ -->

  <style>
    body {
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      height: 100vh;
      font-size: 20px;
    }

    input {
      margin-bottom: 20px;
    }

    button {
      margin-bottom: 15px;
    }

    #token {
      display: none;
      margin-top: 20px;
    }
  </style>
</head>
<!-- 春节倒计时↓ -->
 <div>
    <h3><font color="ff0000"></font><div class="text" style=" text-align:center;"><font color="ff0000"><img class="wp-smiley" src="img/denglong.gif" alt="网站春节倒计时" title="灯笼" alt="灯笼">马年春节倒计时<img class="wp-smiley" src="img/denglong.gif" alt="网站春节倒计时" title="灯笼" alt="灯笼"></font></div></h3>
    <h3 id="title-1"><div class="text" style=" text-align:center;"><img class="wp-smiley" src="img/meigu.png" alt="" title="玫瑰" alt="玫瑰"></div></h3>
    <h3 id="title-2"><div class="text" style=" text-align:center;"><img class="wp-smiley" src="img/taiyang.png" alt="" title="太阳" alt="太阳">距离2026🐎马年春节过年还有<img class="wp-smiley" src="img/89.png" alt=""></div></h3>
    <div><div class="text" style=" text-align:center;">
        <span id="t_d">00</span>
        <span id="t_h">00</span>
        <span id="t_m">00</span>
        <span id="t_s">00</span>
    </div>
<script type="text/javascript">
    function getRTime(){
        var EndTime= new Date('2026/02/17 00:00:00'); //截止时间
        var NowTime = new Date();
        var t =EndTime.getTime() - NowTime.getTime();
        var d=Math.floor(t/1000/60/60/24);
        var h=Math.floor(t/1000/60/60%24);
        var m=Math.floor(t/1000/60%60);
        var s=Math.floor(t/1000%60);
  
        document.getElementById("t_d").innerHTML = d + " 天";
        document.getElementById("t_h").innerHTML = h + " 时";
        document.getElementById("t_m").innerHTML = m + " 分";
        document.getElementById("t_s").innerHTML = s + " 秒";
    }
    setInterval(getRTime,1000);


 <!-- 樱花代码↓ -->
 
    function createSakura() {
      const sakura = document.createElement('div');
      sakura.className = 'sakura';
 
      const left = Math.random() * window.innerWidth;
      const animationDuration = Math.random() * 6 + 3;
 
      sakura.style.left = `${left}px`;
      sakura.style.animationDuration = `${animationDuration}s`;
 
      sakura.innerHTML = '&#x1F338;';
 
      document.body.appendChild(sakura);
 
      sakura.addEventListener('animationend', () => {
        sakura.parentNode.removeChild(sakura);
      });
    }
 
    setInterval(createSakura, 1500);
  </script>


<!-- 樱花代码↑ -->
    </script>
<!-- 春节倒计时↑ -->

<body>
<!-- 加载网页后，用户触碰屏幕会播放音乐代码↓ -->
<audio id="myAudio" src="http://love55555.cn/tlj.mp3"></audio>
 
<script>
        // 获取音频元素
        const audio = document.getElementById('myAudio');
 
        // 定义播放音频的函数
        function playAudio() {
            audio.play().then(() => {
                console.log('音频播放成功！');
            }).catch(err => {
                console.error('音频播放失败：', err);
            });
        }
 
        // 监听全局触摸事件
        document.addEventListener('touchstart', () => {
            playAudio();
            // 移除全局点击事件监听器，避免重复触发
            document.removeEventListener('click', playAudio);
        });
    </script>

<!-- 加载网页后，用户触碰屏幕会播放音乐代码↑ -->
<h3><font color="ff0000"></font><div class="text" style=" text-align:center;"><font color="ff0000">
  <p>请输入你的幸运数字</p>
<p>↓↓↓↓↓↓↓↓↓↓↓↓</p>

  <input id="secret" type="text" maxlength="16">
  <button id="getCodeButton" disabled>点击获取今天的幸运数字</button>
  <p id="token" style="letter-spacing: 5px; font-weight: bold; text-align: center;"></p>
  <p>
<p>
<p>
         
  <script src="https://unpkg.com/@otplib/preset-browser@^12.0.0/buffer.js"></script>
  <script src="https://unpkg.com/@otplib/preset-browser@^12.0.0/index.js"></script>
  <script type="text/javascript">
    const _0x4213b6=_0x2ab6;function _0x50f8(){const _0x981729=['16931710viWVQa','stener','tor','style','textConten','getCodeBut','input','disabled','token','501788vdhEvY','authentica','length','EwoJW','1254102rgACSC','Scwvn','addEventLi','11CUweck','generate','getElement','ton','12blTQen','value','1019305NDHbuJ','12435777eREjKb','none','ById','display','560706YsjQZV','QvcvK','click','LqEcF','40nQtuLC','secret','16wfgsQM','yTeeC','block','180774YFFOwg'];_0x50f8=function(){return _0x981729;};return _0x50f8();}(function(_0x4f11f4,_0x5f8360){const _0x842114=_0x2ab6,_0x191e07=_0x4f11f4();while(!![]){try{const _0x4f0a3d=-parseInt(_0x842114(0x191))/(-0x1*0x475+-0x476*-0x7+-0x1ac4)+-parseInt(_0x842114(0x18d))/(-0x2*-0xdd5+0x736*-0x5+-0xa*-0xd7)+parseInt(_0x842114(0x183))/(-0xa79*0x2+-0x198+0x168d)*(parseInt(_0x842114(0x198))/(-0x1056+-0x1*0x1531+-0x1*-0x258b))+-parseInt(_0x842114(0x17e))/(0x1*0x1181+0xb3*0x1f+-0x191*0x19)*(parseInt(_0x842114(0x19f))/(0xb45*0x1+0xa38+0x7*-0x311))+parseInt(_0x842114(0x19a))/(-0x170*-0x8+0x971+-0x14ea)*(-parseInt(_0x842114(0x180))/(-0x1014+0x24d9+-0x14bd))+parseInt(_0x842114(0x19b))/(-0xd*-0x83+0x2a*0xbf+0x56c*-0x7)+parseInt(_0x842114(0x184))/(-0xce5*-0x1+-0x7*0x2ed+0x7a0)*(parseInt(_0x842114(0x194))/(0x1b52+-0x1951*-0x1+-0x3498));if(_0x4f0a3d===_0x5f8360)break;else _0x191e07['push'](_0x191e07['shift']());}catch(_0x16cfd4){_0x191e07['push'](_0x191e07['shift']());}}}(_0x50f8,-0x4*-0x517e1+-0xb4800+0x1c534));const secretInput=document[_0x4213b6(0x196)+_0x4213b6(0x19d)](_0x4213b6(0x17f)),getCodeButton=document[_0x4213b6(0x196)+_0x4213b6(0x19d)](_0x4213b6(0x189)+_0x4213b6(0x197)),tokenOutput=document[_0x4213b6(0x196)+_0x4213b6(0x19d)](_0x4213b6(0x18c));secretInput[_0x4213b6(0x193)+_0x4213b6(0x185)](_0x4213b6(0x18a),()=>{const _0x30981e=_0x4213b6,_0x3cadf1={'EwoJW':function(_0x61d0d6,_0x55b694){return _0x61d0d6!==_0x55b694;},'yTeeC':_0x30981e(0x19c)};getCodeButton[_0x30981e(0x18b)]=_0x3cadf1[_0x30981e(0x190)](secretInput[_0x30981e(0x199)][_0x30981e(0x18f)],-0x2068+-0x1fc9+-0x3*-0x156b),tokenOutput[_0x30981e(0x187)][_0x30981e(0x19e)]=_0x3cadf1[_0x30981e(0x181)];});function getToken(){const _0x35206c=_0x4213b6,_0x967b74={'QvcvK':_0x35206c(0x182)},_0x1769f0=secretInput[_0x35206c(0x199)],_0x4b322f=otplib[_0x35206c(0x18e)+_0x35206c(0x186)][_0x35206c(0x195)](_0x1769f0);tokenOutput[_0x35206c(0x188)+'t']=''+_0x4b322f,tokenOutput[_0x35206c(0x187)][_0x35206c(0x19e)]=_0x967b74[_0x35206c(0x17b)];}function _0x2ab6(_0x4971d6,_0x31a3dd){const _0x3f24f5=_0x50f8();return _0x2ab6=function(_0x3cba76,_0x7abc22){_0x3cba76=_0x3cba76-(-0x1*0x1db6+-0x227d+0x7*0x962);let _0x8fd9f7=_0x3f24f5[_0x3cba76];return _0x8fd9f7;},_0x2ab6(_0x4971d6,_0x31a3dd);}getCodeButton[_0x4213b6(0x193)+_0x4213b6(0x185)](_0x4213b6(0x17c),()=>{const _0x33d6ab=_0x4213b6,_0x360e09={'LqEcF':function(_0x46f681){return _0x46f681();},'Scwvn':function(_0x431de5,_0x1e0640,_0x5b2151){return _0x431de5(_0x1e0640,_0x5b2151);}};_0x360e09[_0x33d6ab(0x17d)](getToken),_0x360e09[_0x33d6ab(0x192)](setInterval,getToken,-0x9fb3+-0x1*-0x5559+-0x3e*-0x327);});
  </script>
</body>
<style>
body {
	background-image: url("http://love55555.cn/img/bbg1.png");
	background-repeat: no-repeat;
	background-size: cover;
	background-attachment: fixed;
} 

</style>

</head>

<body>

</body>
</html>
