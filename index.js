const burger = document.getElementById('burger');
const menu = document.getElementById('mobileMenu');
const overlay = document.getElementById('overlay');
const closeMenu = document.getElementById('closeMenu');

function openMenu() {
  menu.hidden = false;
  overlay.hidden = false;
  requestAnimationFrame(() => {
    menu.classList.add('is-open');
    overlay.classList.add('is-open');
  });
  burger.setAttribute('aria-expanded', 'true');
  document.body.classList.add('no-scroll');
}

function hideMenu() {
  menu.classList.remove('is-open');
  overlay.classList.remove('is-open');
  burger.setAttribute('aria-expanded', 'false');
  document.body.classList.remove('no-scroll');
  setTimeout(() => { menu.hidden = true; overlay.hidden = true; }, 180);
}

burger.addEventListener('click', () => {
  const expanded = burger.getAttribute('aria-expanded') === 'true';
  expanded ? hideMenu() : openMenu();
});

closeMenu?.addEventListener('click', hideMenu);
overlay.addEventListener('click', () => {

  hideMenu();
  hideChat();
});

document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') { hideMenu(); hideChat(); }
});


function initCarousel(root) {
  const viewport = root.querySelector('.carousel__viewport');
  const track = root.querySelector('.carousel__track');
  const btns = root.querySelectorAll('.carousel__btn');

  const original = track.innerHTML;
  track.innerHTML = original + original;

  let isHover = false;
  let speed = 0.9;      
  let manualBoost = 0;

  function step() {
    if (!isHover) {
      viewport.scrollLeft += speed + manualBoost;
      manualBoost *= 0.90;
    }
    const half = track.scrollWidth / 2;
    if (viewport.scrollLeft >= half) viewport.scrollLeft -= half;
    if (viewport.scrollLeft < 0) viewport.scrollLeft += half;
    requestAnimationFrame(step);
  }
  requestAnimationFrame(step);

  viewport.addEventListener('mouseenter', () => isHover = true);
  viewport.addEventListener('mouseleave', () => isHover = false);
  viewport.addEventListener('focusin', () => isHover = true);
  viewport.addEventListener('focusout', () => isHover = false);

  btns.forEach(btn => {
    btn.addEventListener('click', () => {
      const dir = Number(btn.dataset.dir || 1);
      manualBoost += dir * 22;
    });
  });
}
document.querySelectorAll('.carousel').forEach(initCarousel);
const chatFab = document.getElementById('chatFab');
const chat = document.getElementById('chat');
const chatClose = document.getElementById('chatClose');
const chatForm = document.getElementById('chatForm');
const chatInput = document.getElementById('chatInput');
const chatBody = document.getElementById('chatBody');

function openChat() {
  chat.hidden = false;
  overlay.hidden = false;
  requestAnimationFrame(() => {
    chat.classList.add('is-open');
    overlay.classList.add('is-open');
  });
  chatInput.focus();
}

function hideChat() {
  if (chat.hidden) return;
  chat.classList.remove('is-open');
  overlay.classList.remove('is-open');
  setTimeout(() => {
    chat.hidden = true;
    if (menu.hidden) overlay.hidden = true;
  }, 180);
}

chatFab.addEventListener('click', () => {
  chat.hidden ? openChat() : hideChat();
});
chatClose.addEventListener('click', hideChat);

function addMsg(text, who) {
  const wrap = document.createElement('div');
  wrap.className = `msg ${who === 'me' ? 'msg--me' : 'msg--bot'}`;
  wrap.innerHTML = `
    <div class="msg__bubble">${text}</div>
    <div class="msg__time">acum</div>
  `;
  chatBody.appendChild(wrap);
  chatBody.scrollTop = chatBody.scrollHeight;
}

chatForm.addEventListener('submit', (e) => {
  e.preventDefault();
  const t = (chatInput.value || '').trim();
  if (!t) return;
  addMsg(t, 'me');
  chatInput.value = '';

  setTimeout(() => {
    addMsg('Mulțumesc! Un operator îți va răspunde în curând 😊', 'bot');
  }, 450);
});



