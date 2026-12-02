<?php
$pcAiRoot = (isset($root) ? $root : '');
$pcAiLogged = function_exists('user') && user();
?>
<div class="pc-ai-widget" id="pcAiWidget">
  <button class="pc-ai-launch" id="pcAiLaunch" type="button" aria-label="Open AI assistant" aria-expanded="false">
    <span class="pc-ai-glow"></span>
    <span class="pc-ai-badge" aria-hidden="true">AI</span>
  </button>
  <section class="pc-ai-panel" id="pcAiPanel" aria-hidden="true">
    <div class="pc-ai-head">
      <div class="pc-ai-title-wrap"><span class="pc-ai-mini-badge">AI</span><div><strong>PetCare AI</strong><small>Ask anything · smart answers</small></div></div>
      <button id="pcAiClose" type="button" aria-label="Close">×</button>
    </div>
    <div class="pc-ai-messages" id="pcAiMessages"><div class="pc-ai-msg bot">Hi 👋 Ask me anything — PetCare, your pets, appointments, products, general questions, or something completely different.</div></div>
    <div class="pc-ai-suggestions">
      <button type="button">How do I book a vet?</button>
      <button type="button">My pet is itching</button>
      <button type="button">What can you ask?</button>
    </div>
    <form class="pc-ai-form" id="pcAiForm"><input id="pcAiInput" autocomplete="off" placeholder="Ask anything..." maxlength="3000"><button type="submit" aria-label="Send">➤</button></form>
    <div class="pc-ai-login" style="font-size:10px;padding:7px 12px;border-top:0">Sign in to let PetCare AI use your saved pet details.</div>
  </section>
</div>
<style>
.pc-ai-widget{position:fixed;right:24px;bottom:22px;z-index:99999;font-family:Inter,Arial,sans-serif}
.pc-ai-launch{position:relative;width:62px;height:62px;padding:0;border:2px solid rgba(255,255,255,.9);border-radius:50%;background:linear-gradient(145deg,#0d82ff,#0757d9);display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 16px 40px rgba(0,79,190,.32),inset 0 1px 0 rgba(255,255,255,.45);transition:transform .25s ease,box-shadow .25s ease}
.pc-ai-launch:hover{transform:translateY(-5px) scale(1.06);box-shadow:0 22px 55px rgba(0,79,190,.44),inset 0 1px 0 rgba(255,255,255,.55)}
.pc-ai-glow{position:absolute;inset:4px;border:1px solid rgba(255,255,255,.4);border-radius:50%;animation:pcAiGlow 2.2s ease-in-out infinite;pointer-events:none}
.pc-ai-badge{position:relative;z-index:2;font-size:18px;font-weight:800;letter-spacing:-.8px;color:#fff;text-shadow:0 1px 2px rgba(0,35,90,.28)}
.pc-ai-mini-badge{width:31px;height:31px;border-radius:10px;background:rgba(255,255,255,.16);border:1px solid rgba(255,255,255,.28);display:grid;place-items:center;font-size:12px;font-weight:800;letter-spacing:-.4px;color:#fff;box-shadow:inset 0 1px 0 rgba(255,255,255,.2)}
.pc-ai-panel{position:absolute;right:0;bottom:76px;width:380px;max-width:calc(100vw - 28px);height:535px;background:rgba(255,255,255,.97);backdrop-filter:blur(24px);-webkit-backdrop-filter:blur(24px);border:1px solid rgba(210,228,247,.9);border-radius:22px;box-shadow:0 32px 100px rgba(7,35,70,.28);overflow:hidden;opacity:0;transform:translateY(18px) scale(.95);pointer-events:none;transition:.3s cubic-bezier(.2,.8,.2,1);display:flex;flex-direction:column}
.pc-ai-panel.open{opacity:1;transform:none;pointer-events:auto}
.pc-ai-head{padding:17px 17px 16px;background:linear-gradient(135deg,#002653,#075fc8);color:#fff;display:flex;justify-content:space-between;align-items:center}.pc-ai-title-wrap{display:flex;align-items:center;gap:10px}.pc-ai-head strong{display:block;font-size:15px}.pc-ai-head small{display:block;margin-top:3px;color:#cfe4ff;font-size:11px}.pc-ai-head button{border:0;background:rgba(255,255,255,.12);color:#fff;width:32px;height:32px;border-radius:50%;font-size:22px;cursor:pointer}
.pc-ai-messages{flex:1;overflow:auto;padding:18px;background:linear-gradient(#f7fbff,#fff)}.pc-ai-msg{max-width:88%;padding:11px 13px;border-radius:14px;margin-bottom:10px;font-size:13px;line-height:1.58;white-space:pre-wrap;animation:pcAiMsg .25s ease}.pc-ai-msg.bot{background:#edf5ff;color:#29425d;border-top-left-radius:5px}.pc-ai-msg.user{margin-left:auto;background:#087cff;color:#fff;border-top-right-radius:5px}.pc-ai-msg.typing{opacity:.7}.pc-ai-msg.typing:after{content:"";display:inline-block;width:20px;height:5px;margin-left:6px;background:radial-gradient(circle,#3d77ad 1.5px,transparent 2px) 0 50%/7px 7px repeat-x;vertical-align:middle;animation:pcDots .7s linear infinite}
.pc-ai-suggestions{display:flex;gap:6px;padding:8px 12px;overflow:auto;border-top:1px solid #e8eef5}.pc-ai-suggestions button{white-space:nowrap;border:1px solid #d9e7f5;background:#fff;color:#1766b9;border-radius:999px;padding:7px 10px;font-size:11px;cursor:pointer}.pc-ai-suggestions button:hover{background:#edf6ff}
.pc-ai-form{display:flex;gap:8px;padding:12px;border-top:1px solid #e5edf5;background:#fff}.pc-ai-form input{min-width:0;flex:1;border:1px solid #d9e5f0;border-radius:13px;padding:12px 13px;outline:none;font:inherit;font-size:13px}.pc-ai-form input:focus{border-color:#087cff;box-shadow:0 0 0 3px rgba(8,124,255,.1)}.pc-ai-form button{width:46px;border:0;border-radius:13px;background:#087cff;color:#fff;font-size:18px;cursor:pointer}.pc-ai-login{padding:20px;font-size:13px;line-height:1.6;color:#62758a;border-top:1px solid #e5edf5}.pc-ai-login a{color:#087cff;font-weight:700}.pc-ai-widget.busy .pc-ai-launch{animation:pcAiBusy .8s infinite alternate}
@keyframes pcAiGlow{0%,100%{transform:scale(.94);opacity:.25}50%{transform:scale(1.06);opacity:.7}}@keyframes pcAiMsg{from{opacity:0;transform:translateY(5px)}}@keyframes pcAiBusy{to{box-shadow:0 18px 58px rgba(0,124,255,.56)}}@keyframes pcDots{to{background-position:7px 0}}
@media(max-width:600px){.pc-ai-widget{right:14px;bottom:14px}.pc-ai-panel{right:-2px;bottom:70px;height:min(535px,calc(100vh - 95px));width:min(380px,calc(100vw - 28px))}}
</style>
<script>
(function(){
 const launch=document.getElementById('pcAiLaunch'),panel=document.getElementById('pcAiPanel'),close=document.getElementById('pcAiClose'),form=document.getElementById('pcAiForm'),input=document.getElementById('pcAiInput'),messages=document.getElementById('pcAiMessages'),widget=document.getElementById('pcAiWidget');
 if(!launch||!panel)return;
 function toggle(force){const open=force===undefined?!panel.classList.contains('open'):force;panel.classList.toggle('open',open);panel.setAttribute('aria-hidden',String(!open));launch.setAttribute('aria-expanded',String(open));if(open&&input)input.focus()}
 launch.addEventListener('click',()=>toggle());if(close)close.addEventListener('click',()=>toggle(false));document.addEventListener('keydown',e=>{if(e.key==='Escape')toggle(false)});
 document.querySelectorAll('.pc-ai-suggestions button').forEach(b=>b.addEventListener('click',()=>{if(input){input.value=b.textContent;input.focus()}}));
 if(form){form.addEventListener('submit',async e=>{e.preventDefault();const text=input.value.trim();if(!text)return;add(text,'user');input.value='';widget.classList.add('busy');const typing=add('Thinking','bot','typing');try{const r=await fetch('<?=$pcAiRoot?>api/ai.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({message:text})});const data=await r.json();typing.remove();if(!r.ok)throw new Error(data.reply||'Request failed');add(data.reply||'I could not answer that right now. Please try again.','bot')}catch(err){typing.remove();add(err.message||'I’m having trouble connecting right now. Please try again.','bot')}finally{widget.classList.remove('busy')}})}
 function add(text,who,extra){const d=document.createElement('div');d.className='pc-ai-msg '+who+(extra?' '+extra:'');d.textContent=text;messages.appendChild(d);messages.scrollTop=messages.scrollHeight;return d}
})();
</script>
