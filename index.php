<!doctype html>
<html lang="ro">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Ronell — Librărie online</title>
  <meta name="description" content="Ronell — librărie online: noutăți, bestselleruri, ediții cadou și promoții." />

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="css/style.css" />
</head>

<body>
  <div class="overlay" id="overlay" hidden></div>

  <header class="site-header">
    <nav class="nav" aria-label="Navigație principală">

      <a class="brand" href="#" aria-label="Ronell - pagina principală">
        <span class="brand__r">R</span><span class="brand__rest">onell</span>
      </a>

      <form class="search" role="search" aria-label="Caută cărți">
        <span class="search__icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" width="18" height="18"><path d="M10.5 3a7.5 7.5 0 1 0 4.78 13.29l4.21 4.21a1 1 0 0 0 1.42-1.42l-4.21-4.21A7.5 7.5 0 0 0 10.5 3Zm0 2a5.5 5.5 0 1 1 0 11 5.5 5.5 0 0 1 0-11Z"/></svg>
        </span>
        <label class="sr-only" for="q">Căutare</label>
        <input id="q" class="search__input" type="search" placeholder="Caută o carte, un autor, un gen..." autocomplete="off" />
        <button class="btn btn--soft search__btn" type="submit">Caută</button>
      </form>

      <div class="nav__actions">
        <?php session_start(); ?>

<a href="<?php echo isset($_SESSION['user']) ? 'cabinet.php' : 'login.php'; ?>" 
   class="icon-btn" aria-label="Cont">

  <svg viewBox="0 0 24 24" width="20" height="20">
    <path d="M12 12a4.5 4.5 0 1 0-4.5-4.5A4.5 4.5 0 0 0 12 12Zm0 2c-4.42 0-8 2.24-8 5a1 1 0 0 0 2 0c0-1.5 2.69-3 6-3s6 1.5 6 3a1 1 0 0 0 2 0c0-2.76-3.58-5-8-5Z"/>
  </svg>

</a>

        <button class="icon-btn" type="button" aria-label="Coș">
          <svg viewBox="0 0 24 24" width="20" height="20"><path d="M8 7V6a4 4 0 0 1 8 0v1h3a1 1 0 0 1 1 1l-1.2 12a2 2 0 0 1-2 2H7.2a2 2 0 0 1-2-2L4 8a1 1 0 0 1 1-1h3Zm2 0h4V6a2 2 0 0 0-4 0v1Z"/></svg>
          <span class="badge" aria-label="Produse în coș: 2">0</span>
        </button>

        <button class="burger" type="button" id="burger"
          aria-label="Deschide meniul" aria-controls="mobileMenu" aria-expanded="false">
          <span></span><span></span><span></span>
        </button>
      </div>

      <ul class="nav-links" aria-label="Secțiuni">
        <li><a href="#">Catalog</a></li>
        <li><a href="#">Noutăți</a></li>
        <li><a href="#">Reduceri</a></li>
        <li><a href="#">Ediții cadou</a></li>
        <li><a href="#contacte">Contacte</a></li>
      </ul>

      <aside class="mobile-menu" id="mobileMenu" aria-label="Meniu mobil" hidden>
        <div class="mobile-menu__top">
          <strong><span class="brand__r">R</span>onell</strong>
          <button class="icon-btn" id="closeMenu" type="button" aria-label="Închide meniul">
            <svg viewBox="0 0 24 24" width="20" height="20"><path d="M18.3 5.7a1 1 0 0 0-1.4 0L12 10.6 7.1 5.7a1 1 0 0 0-1.4 1.4l4.9 4.9-4.9 4.9a1 1 0 1 0 1.4 1.4l4.9-4.9 4.9 4.9a1 1 0 0 0 1.4-1.4L13.4 12l4.9-4.9a1 1 0 0 0 0-1.4Z"/></svg>
          </button>
        </div>

        <div class="mobile-menu__search">
          <label class="sr-only" for="mq">Căutare</label>
          <input id="mq" type="search" placeholder="Caută..." />
        </div>

        <ul class="mobile-menu__links">
          <li><a href="pages/romance.html">Romane</a></li> 
          <li><a href="pages/manga.html">Manga</a></li>
          <li><a href="pages/copii.html">Cărți pentru copii</a></li>
          <li><a href="pages/fantasy.html">Fantasy</a></li>
          <li><a href="#contacte">Contacte</a></li>
        </ul>

        <div class="mobile-menu__cta">
          <button class="btn btn--primary" type="button">Autentificare</button>
          <button class="btn btn--soft" type="button">Deschide coșul</button>
        </div>
      </aside>
    </nav>
  </header>

  <main>
    <section class="hero" aria-label="Banner principal">
      <div class="hero__bg" role="img" aria-label="Fundal"></div>

      <div class="hero__content">
        <p class="hero__tag">Selecții perfecte • Livrare rapidă • Reduceri plăcute</p>
        <h1 class="hero__title">Găsește cartea care va deveni confortul tău.</h1>
        <p class="hero__text">
          Noutăți, bestselleruri și ediții rare — într-un spațiu delicat și cald, Ronell.
        </p>

        <div class="hero__actions">
          <a class="btn btn--primary" href="#reco1">Vezi recomandările</a>
          <a class="btn btn--soft" href="#">Deschide catalogul</a>
        </div>
      </div>

      <div class="wave wave--bottom" aria-hidden="true"></div>
    </section>

    <section class="chips" aria-label="Categorii rapide">
      <div class="chips__row">
        <a class="chip chip--hot" href="#">În top</a>
        <a class="chip" href="#">-15% off</a>
        <a class="chip" href="#">Noutăți</a>
        <a class="chip" href="#">Romane</a>
        <a class="chip" href="#">Fantasy</a>
        <a class="chip" href="#">Manga</a>
        <a class="chip" href="#">Copii</a>
        <a class="chip" href="#">Ediții cadou</a>
      </div>
    </section>


    <section class="section" id="reco1" aria-label="Recomandările săptămânii">
      <div class="section__head">
        <h2 class="section__title">Recomandările săptămânii</h2>
        <p class="section__sub">Am pregătit o selecție pe care îți vine s-o răsfoiești toată ziua 💗</p>
      </div>

      <div class="wide">
        <div class="carousel" data-carousel="reco-week">
          <button class="carousel__btn" type="button" data-dir="-1" aria-label="Înapoi"><span aria-hidden="true">‹</span></button>

          <div class="carousel__viewport" tabindex="0" aria-label="Slider cărți">
            <div class="carousel__track">
              <article class="book">
                <div class="book__cover">
                  <img src="https://images-us.bookshop.org/ingram/9780593336861.jpg?v=e72aaed23aebd1dd936ce3d020ba1e3b"   alt="Love, Theoretically"/>
                </div>
                <h3 class="book__title">Love, Theoretically</h3>
                <p class="book__meta">roman</p>
                <div class="book__bottom">
                  <span class="book__price">280 lei</span>
                  <button class="mini-btn" type="button">În coș</button>
                </div>
              </article>
              
              
              <article class="book">
                <div class="book__cover">
                  <img src="https://alihazelwood.com/wp-content/uploads/2021/01/unnamed-1.jpg" alt="The love hypothesis" />
                </div>
                <h3 class="book__title">The love hypothesis</h3>
                <p class="book__meta">roman</p>
                <div class="book__bottom">
                  <span class="book__price">290 lei</span>
                  <button class="mini-btn" type="button">În coș</button>
                </div>
              </article>
              
              <article class="book">
                <div class="book__cover">
                  <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSmZI3ZSglduECJrPHFrgt2nIVW__ahkjG0UA&s" alt="Stuck with you" />
                </div>
                <h3 class="book__title">Stuck with you</h3>
                <p class="book__meta">non-ficțiune</p>
                <div class="book__bottom">
                  <span class="book__price">179 lei</span>
                  <button class="mini-btn" type="button">În coș</button>
                </div>
              </article>
              
              <article class="book">
                <div class="book__cover">
                  <img src="https://images.penguinrandomhouse.com/cover/9780593641057" alt="Deep end" />
                </div>
                <h3 class="book__title">Deep end</h3>
                <p class="book__meta">roman</p>
                <div class="book__bottom">
                  <span class="book__price">275 lei</span>
                  <button class="mini-btn" type="button">În coș</button>
                </div>
              </article>
              
              <article class="book">
                <div class="book__cover">
                  <img src="https://carturesti.md/img-prod/303316720-0.jpeg" alt="Iubirea e o artă" />
                </div>
                <h3 class="book__title">Iubirea e o artă</h3>
                <p class="book__meta">roman</p>
                <div class="book__bottom">
                  <span class="book__price">250 lei</span>
                  <button class="mini-btn" type="button">În coș</button>
                </div>
              </article>
            </div>
          </div>

          <button class="carousel__btn" type="button" data-dir="1" aria-label="Înainte"><span aria-hidden="true">›</span></button>
        </div>
      </div>
    </section>

    <section class="section" aria-label="Reduceri și hituri">
      <div class="section__head">
        <h2 class="section__title">Reduceri &amp; Bestselleruri</h2>
        <p class="section__sub">Cele mai dorite titluri — profită cât sunt disponibile.</p>
      </div>

      <div class="wide">
        <div class="carousel" data-carousel="sale-hits">
          <button class="carousel__btn" type="button" data-dir="-1" aria-label="Înapoi"><span aria-hidden="true">‹</span></button>

          <div class="carousel__viewport" tabindex="0" aria-label="Slider cărți">
            <div class="carousel__track">
              <article class="book book--sale">
                <div class="ribbon">-15%</div>
                <div class="book__cover">
                  <img src="https://m.media-amazon.com/images/S/compressed.photo.goodreads.com/books/1730451646i/181344829.jpg" alt="Bride" />
                </div>
                <h3 class="book__title">Bride</h3>
                <p class="book__meta">fantasy</p>
                <div class="book__bottom">
                  <span class="book__price"><s>300</s> 250 lei</span>
                  <button class="mini-btn" type="button">În coș</button>
                </div>
              </article>
            
              <article class="book book--sale">
                <div class="ribbon">-15%</div>
                <div class="book__cover">
                  <img src="https://cdn4.libris.ro/img/pozeprod/43931/43930586-2.jpg?ver=1" alt="Magie cu miros de brad" />
                </div>
                <h3 class="book__title">Magie cu miros de brad</h3>
                <p class="book__meta">roman</p>
                <div class="book__bottom">
                  <span class="book__price"><s>199</s> 169 lei</span>
                  <button class="mini-btn" type="button">În coș</button>
                </div>
              </article>
            
              <article class="book">
                <div class="book__cover">
                  <img src="https://carturesti.md/img-prod/315043722-0.jpeg" alt="Hochei prajituri si dragoste" />
                </div>
                <h3 class="book__title">Hochei prajituri si dragoste</h3>
                <p class="book__meta">roman</p>
                <div class="book__bottom">
                  <span class="book__price">375 lei</span>
                  <button class="mini-btn" type="button">În coș</button>
                </div>
              </article>
            
              <article class="book">
                <div class="book__cover">
                  <img src="https://prod-bb-images.akamaized.net/book-covers/coverimage-9788822795823-streetlib-2025-05-21t05-48.jpg?w=200" alt="Clătite cu căpușuni și dragoste" />
                </div>
                <h3 class="book__title">Clătite cu căpușuni și dragoste</h3>
                <p class="book__meta">fantasy</p>
                <div class="book__bottom">
                  <span class="book__price">245 lei</span>
                  <button class="mini-btn" type="button">În coș</button>
                </div>
              </article>
            
              <article class="book">
                <div class="book__cover">
                  <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS28OslstX_w3KdBA8ou2E_kOvq1658NKBlaA&s" alt="Citirea aurei pentru incepatori" />
                </div>
                <h3 class="book__title">Citirea aurei pentru incepatori</h3>
                <p class="book__meta">non-ficțiune</p>
                <div class="book__bottom">
                  <span class="book__price">189 lei</span>
                  <button class="mini-btn" type="button">În coș</button>
                </div>
              </article>
            
              <article class="book">
                <div class="book__cover">
                  <img src="https://i.gr-assets.com/images/S/compressed.photo.goodreads.com/books/1721748776l/59651557.jpg" alt="Under one roof" />
                </div>
                <h3 class="book__title">Under one roof</h3>
                <p class="book__meta">roman</p>
                <div class="book__bottom">
                  <span class="book__price">205 lei</span>
                  <button class="mini-btn" type="button">În coș</button>
                </div>
              </article>
            </div>
          </div>

          <button class="carousel__btn" type="button" data-dir="1" aria-label="Înainte"><span aria-hidden="true">›</span></button>
        </div>
      </div>
    </section>

    <section class="section section--soft" aria-label="Informații">
      <div class="wave wave--top" aria-hidden="true"></div>
    
      <div class="say">
        <div class="say__container">
          <header class="say__head">
            <h2 class="say__title">Detalii despre noi</h2>
            <div class="say__lines" aria-hidden="true">
              <span></span>
              <span></span>
            </div>
          </header>
    
          <div class="say__grid">
            <article class="bubble">
              <div class="bubble__quote" aria-hidden="true">“</div>
              <h3 class="bubble__title">Livrare gratis</h3>
              <p class="bubble__text">
                Livrare gratis de la <strong>400 lei</strong> în raza orașului Chișinău.<br>
                Livrare Moldova gratis de la <strong>700 lei</strong> în afara razei orașului Chișinău.
              </p>
            </article>
    
            <article class="bubble">
              <div class="bubble__quote" aria-hidden="true">“</div>
              <h3 class="bubble__title">Suport Clienți</h3>
              <p class="bubble__text">
                Suport pentru clienți pe telefon și email.
                <br><br>
                <a class="bubble__link" href="tel:+37379545544">079 545 544</a>
              </p>
            </article>
    
            <article class="bubble">
              <div class="bubble__quote" aria-hidden="true">“</div>
              <h3 class="bubble__title">Plata cu cardul</h3>
              <p class="bubble__text">
                Plata cu card securizat.<br>
                Achitarea prin intermediul băncii.
              </p>
            </article>
          </div>
        </div>
      </div>
    </section>

    <section id="contacte" class="contact" aria-label="Contacte">
      <div class="wide contact__wrap">
        <header class="contact__head">
          <h2 class="contact__title">Contactează-ne</h2>
          <p class="contact__sub">
            Ai o întrebare? Scrie-ne și revenim cât mai rapid 💗
          </p>
        </header>
    
        <div class="contact__grid">
          <div class="contact__left">
            <div class="contact__cards">
              <article class="contact-card">
                <div class="contact-card__icon" aria-hidden="true">
                
                  <svg viewBox="0 0 24 24" width="22" height="22">
                    <path d="M6.6 10.8c1.3 2.6 3.4 4.7 6 6l2-2a1 1 0 0 1 1-.2c1 .3 2.1.5 3.2.5a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.3 21 3 13.7 3 4a1 1 0 0 1 1-1h3.4a1 1 0 0 1 1 1c0 1.1.2 2.2.5 3.2a1 1 0 0 1-.2 1l-2.1 2.6Z"/>
                  </svg>
                </div>
                <h3 class="contact-card__title">Telefon</h3>
                <a class="contact-card__text" href="tel:+37379545544">+373 79 545 544</a>
              </article>
    
              <article class="contact-card">
                <div class="contact-card__icon" aria-hidden="true">
                
                  <svg viewBox="0 0 24 24" width="22" height="22">
                    <path d="M20 12a8 8 0 0 1-11.9 7L4 20l1.1-3.9A8 8 0 1 1 20 12Zm-8 6a6 6 0 1 0-5.1-2.8l.2.3-.6 2.1 2.1-.6.3.2A5.9 5.9 0 0 0 12 18Zm3.2-3.4c-.2.5-1 .9-1.4 1-.4.1-.9.2-2-.2s-2.4-1.5-3.2-2.6c-.8-1.1-1.1-2-1.1-2.7 0-.7.4-1.2.6-1.4.2-.2.4-.2.6-.2h.4c.2 0 .3.1.4.4l.6 1.4c.1.2.1.3 0 .5l-.2.3c-.1.2-.3.3-.2.6.1.3.4.9 1 1.4.6.6 1.1.8 1.4 1 .2.1.4.1.5 0l.6-.7c.2-.2.3-.2.5-.1l1.5.7c.2.1.3.2.2.6Z"/>
                  </svg>
                </div>
                <h3 class="contact-card__title">WhatsApp</h3>
                <a class="contact-card__text" href="https://wa.me/37379545544" target="_blank" rel="noopener">
                  Scrie-ne pe WhatsApp
                </a>
              </article>
    
              <article class="contact-card">
                <div class="contact-card__icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" width="22" height="22">
                    <path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 4-8 5L4 8V6l8 5 8-5v2Z"/>
                  </svg>
                </div>
                <h3 class="contact-card__title">Email</h3>
                <a class="contact-card__text" href="mailto:support@ronell.md">support@ronell.md</a>
              </article>
    
              <article class="contact-card">
                <div class="contact-card__icon" aria-hidden="true">
                  <svg viewBox="0 0 24 24" width="22" height="22">
                    <path d="M12 2a7 7 0 0 0-7 7c0 5.3 7 13 7 13s7-7.7 7-13a7 7 0 0 0-7-7Zm0 10a3 3 0 1 1 0-6 3 3 0 0 1 0 6Z"/>
                  </svg>
                </div>
                <h3 class="contact-card__title">Adresă</h3>
                <p class="contact-card__text">
                  Chișinău, str. Exemplu 10<br>
                  Luni–Vineri: 10:00–18:00
                </p>
              </article>
            </div>
    
            <div class="contact__map" aria-label="Hartă">
              <iframe
                title="Harta Ronell"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                src="https://www.google.com/maps?q=Chisinau&output=embed">
              </iframe>
            </div>
          </div>
    
          <!-- RIGHT -->
          <div class="contact__right">
            <h3 class="contact__rightTitle">Scrie-ne un mesaj</h3>
            <p class="contact__rightSub">Completează formularul și îți răspundem în cel mai scurt timp.</p>
    
            <form class="contact-form" action="#" method="post">
              <div class="contact-form__row">
                <label class="contact-form__label" for="cname">Nume</label>
                <input class="contact-form__input" id="cname" name="name" type="text" placeholder="Numele tău" required>
              </div>
    
              <div class="contact-form__row">
                <label class="contact-form__label" for="cemail">Email</label>
                <input class="contact-form__input" id="cemail" name="email" type="email" placeholder="email@exemplu.com" required>
              </div>
    
              <div class="contact-form__row">
                <label class="contact-form__label" for="csubj">Subiect</label>
                <input class="contact-form__input" id="csubj" name="subject" type="text" placeholder="De exemplu: comandă / livrare">
              </div>
    
              <div class="contact-form__row">
                <label class="contact-form__label" for="cmsg">Mesaj</label>
                <textarea class="contact-form__textarea" id="cmsg" name="message" rows="5" placeholder="Scrie mesajul tău..." required></textarea>
              </div>
    
              <button class="btn btn--primary contact-form__btn" type="submit">Trimite</button>
            </form>
          </div>
        </div>
      </div>
    </section>

    <footer class="footer">
      <div class="wide footer__row">
        <div>
          <strong><span class="brand__r">R</span>onell</strong>
          <p class="muted">Your Favourite Book Store</p>
        </div>
        <div class="footer__links">
          <a href="#">Livrare</a>
          <a href="#">Plată</a>
          <li><a href="#contacte">Contacte</a></li>
        </div>
      </div>
    </footer>
  </main>

  <button class="chat-fab" id="chatFab" aria-label="Deschide chat">
    <span class="chat-fab__dot" aria-hidden="true"></span>
    <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
      <path d="M12 3c-5 0-9 3.58-9 8 0 2.22 1.05 4.23 2.77 5.68L5 21l4.05-2.03c.93.2 1.92.31 2.95.31 5 0 9-3.58 9-8s-4-8-9-8Zm-4 9h8a1 1 0 0 0 0-2H8a1 1 0 0 0 0 2Zm0-3h5a1 1 0 0 0 0-2H8a1 1 0 0 0 0 2Z"/>
    </svg>
  </button>

  <section class="chat" id="chat" aria-label="Chat suport" hidden>
    <div class="chat__head">
      <strong>Ronell Support</strong>
      <button class="icon-btn chat__close" id="chatClose" type="button" aria-label="Închide chat">
        <svg viewBox="0 0 24 24" width="18" height="18"><path d="M18.3 5.7a1 1 0 0 0-1.4 0L12 10.6 7.1 5.7a1 1 0 0 0-1.4 1.4l4.9 4.9-4.9 4.9a1 1 0 1 0 1.4 1.4l4.9-4.9 4.9 4.9a1 1 0 0 0 1.4-1.4L13.4 12l4.9-4.9a1 1 0 0 0 0-1.4Z"/></svg>
      </button>
    </div>

    <div class="chat__body" id="chatBody">
      <div class="msg msg--bot">
        <div class="msg__bubble">Salut! 👋 Cu ce te pot ajuta?</div>
        <div class="msg__time">acum</div>
      </div>
    </div>

    <form class="chat__form" id="chatForm" autocomplete="off">
      <label class="sr-only" for="chatInput">Mesaj</label>
      <input id="chatInput" type="text" placeholder="Scrie un mesaj..." />
      <button class="btn btn--primary" type="submit">Trimite</button>
    </form>
  </section>
  <script src="index.js"></script>
</body>
</html>