<?php
/**
 * Homepage (new layout) – converted from home-ref/ctrls-homepage-staging.html to the CtrlS theme standards.
 * Rollback: replace this file with front-page-old.php (kept locally, not on the server).
 *
 * Deploy note: page-deploy.php minifies this HTML (newlines -> spaces, "//" lines removed),
 * so the inline JS below uses semicolons everywhere and only block comments.
 */
define('CTRLS_NEW_HOME', true); // footer.php skips the old homepage script (DDssqs5rs8Ip.js) while this is set

/* Homepage CSS: printed in <head> (right after global.css), so the ticker and hero are never painted as plain text
 * while the rest of the page is still downloading. Keep it here, not at the bottom of the page. */
add_action('wp_head', function () { ?>
    <style>
        /* =====================================================================
           Homepage – styles the shared Tailwind build (global.css) does not cover.
           Everything is scoped to .home-hero, .hv and hv-* names (none exist in global.css).
           Sizes are in rem, so they scale with the site's fluid root font size.
           ===================================================================== */

        /* ---------- 01 Hero ---------- */
        .home-hero{min-height:100vh;background:radial-gradient(ellipse at 70% 40%,rgba(0,70,65,.9),#000 70%)}
        .home-hero::after{content:"";position:absolute;left:0;right:0;bottom:0;height:46%;background:linear-gradient(180deg,rgba(0,0,0,0) 0%,rgba(0,0,0,.88) 55%,#000 100%);pointer-events:none;z-index:1}
        .home-hero #hall{opacity:.85}
        .home-hero-shade{background:linear-gradient(90deg,rgba(0,0,0,.92) 0%,rgba(0,0,0,.55) 48%,rgba(0,0,0,.1) 100%);transition:opacity 1.2s}
        .home-hero.intro .home-hero-shade{opacity:.35}
        .home-hero.intro #heroFinal{display:none}
        /* 768px+: during the intro the final content keeps its place (invisible), so Skip intro and Replay intro sit at
           exactly the same spot; its entrance animations wait until the intro ends; the intro lines are centred over it. */
        @media (min-width:768px){
            .home-hero.intro #heroFinal{display:block;visibility:hidden}
            .home-hero.intro #heroH1 .w,.home-hero.intro .home-hero-lead,.home-hero.intro .home-hero-ctas{animation:none}
            .home-hero.intro #heroIntro{position:absolute;left:2rem;right:2rem;top:50%;transform:translateY(-50%)}
            .home-hero.intro .home-hero-skip{visibility:visible}
        }
        @media (min-width:1024px){.home-hero.intro #heroIntro{left:3rem}}
        .home-hero:not(.intro) #heroIntro,.home-hero:not(.intro) .home-hero-skip{display:none}
        /* Replay intro: shown once the intro has finished (or was skipped); desktop/tablet only, like the intro itself */
        .home-hero-replay{display:none}
        .home-hero:not(.intro) .home-hero-replay{display:inline-flex;align-items:center;gap:.8rem}
        .home-hero-replay svg{width:1.4rem;height:1.4rem;flex-shrink:0}
        #heroStats{position:relative}
        .home-hero-replay,.home-hero-skip{right:0;top:calc(100% + 1.2rem);white-space:nowrap} /* tablet: under the stats, right-aligned */
        @media (min-width:1280px){.home-hero-replay,.home-hero-skip{top:calc(100% + 2.7rem);right:-14rem;transform:translateY(-50%)}} /* desktop: far right, level with the "Figures as stated" line */
        @media (max-width:767px){.home-hero:not(.intro) .home-hero-replay{display:none}}
        @media (max-width:767px){.home-hero.intro #heroFinal{display:block}.home-hero #heroIntro,.home-hero .home-hero-skip{display:none}} /* mobile: no intro, hero shows straight away */
        .home-hero-iline{max-width:100%;opacity:0;transform:translateY(2.4rem);transition:opacity .7s,transform .7s}
        .home-hero-iline.on{opacity:1;transform:none}
        .home-hero-iline.off{opacity:0;transform:translateY(-2.4rem)}
        @media (min-width:768px){.home-hero-iline{max-width:48vw}}
        .home-hero-kicker{letter-spacing:.18em;text-transform:uppercase;color:var(--color-light-green)}
        .home-hero #heroH1 .w{display:inline-block;opacity:0;transform:translateY(3rem);animation:homeHeroWordUp .8s cubic-bezier(.2,.7,.2,1) forwards}
        .home-hero-lead{opacity:0;animation:homeHeroFade 1s .9s forwards}
        .home-hero-ctas{opacity:0;animation:homeHeroFade 1s 1.1s forwards}
        @keyframes homeHeroWordUp{to{opacity:1;transform:none}}
        @keyframes homeHeroFade{to{opacity:1}}
        .home-hero-stats{border-top:1px solid rgba(70,185,70,.22)}
        .home-hero-stat{margin-bottom:2rem}
        .home-hero-stat:nth-child(odd){border-right:1px solid rgba(70,185,70,.22);margin-right:2rem}
        @media (min-width:1280px){
            .home-hero-stat{border-right:1px solid rgba(70,185,70,.22);margin-right:2.4rem;margin-bottom:0}
            .home-hero-stat:last-child{border-right:none;margin-right:0}
        }
        .home-hero-num{line-height:1.1}
        .home-hero-lbl{margin-top:.8rem}
        @media (min-width:1280px){.home-hero-num{font-size:var(--text-4xl);line-height:1.05}.home-hero-lbl{margin-top:1.2rem}}
        .home-hero-unit{font-size:.5em;margin-left:.4rem;color:var(--color-light-green)}
        .home-hero-pre{font-style:normal;font-size:.36em;color:var(--color-light-green);margin-right:.8rem;vertical-align:.9em}
        /* News ticker fixed above the header (this CSS is only on the homepage) */
        body{padding-top:3.8rem}
        header.fixed{top:3.8rem}
        /* Once the page scrolls (home.v12.js adds body.hv-scrolled on real scrolling only, never on menu hover), slide the ticker away and put the header back at the top */
        .hv-ticker{transition:transform .3s ease}
        body.hv-scrolled .hv-ticker{transform:translateY(-100%)}
        body.hv-scrolled header.fixed{top:0}
        .hv-ticker{position:fixed;left:0;right:0;top:0;z-index:51;height:3.8rem;display:flex;align-items:center;background:#000;border-bottom:1px solid rgba(70,185,70,.22);font-size:1.3rem;color:var(--color-grey-2)}
        .hv-tk-tag{flex:none;height:100%;display:flex;align-items:center;padding:0 1.4rem;background:var(--color-light-green);color:#000;font-size:1.1rem;letter-spacing:.12em}
        .hv-tk-view{flex:1;min-width:0;height:100%;overflow:hidden;display:flex;align-items:center;-webkit-mask-image:linear-gradient(90deg,transparent,#000 3rem,#000 calc(100% - 4rem),transparent);mask-image:linear-gradient(90deg,transparent,#000 3rem,#000 calc(100% - 4rem),transparent)}
        .hv-tk-track{display:flex;width:max-content;white-space:nowrap;animation:hvTick 45s linear infinite}
        .hv-tk-track span{display:inline-flex;align-items:center;padding:0 5.6rem 0 0}
        .hv-tk-track span::before{content:"";width:.7rem;height:.7rem;margin-right:1.2rem;background:var(--color-light-green);flex:none}
        .hv-ticker:hover .hv-tk-track,.hv-ticker:focus-within .hv-tk-track{animation-play-state:paused}
        .hv-tk-all{flex:none;height:100%;display:flex;align-items:center;white-space:nowrap;gap:.8rem;padding:0 1.6rem 0 1.2rem;color:var(--color-light-green);font-size:1.2rem;transition:color .2s}
        .hv-tk-all:hover{color:#fff}
        @keyframes hvTick{to{transform:translateX(-50%)}}
        @media (max-width:767px){body{padding-top:3rem}header.fixed{top:3rem}.hv-ticker{height:3rem;font-size:1.15rem}.hv-tk-tag{padding:0 1rem;font-size:.95rem}.hv-tk-all{font-size:1.05rem;padding:0 1.2rem 0 .8rem}.hv-tk-track span{padding-right:4rem}.hv-tk-track span::before{width:.6rem;height:.6rem;margin-right:1rem}}
        @media (min-width:1280px){body{padding-top:4rem}header.fixed{top:4rem}.hv-ticker{height:4rem;font-size:1.4rem}.hv-tk-tag{padding:0 2rem}.hv-tk-all{padding-right:3rem}}
        .home-hero-skip,.home-hero-replay{color:var(--color-grey-1);border:1px solid rgba(70,185,70,.4);background:transparent;transition:border-color .2s,color .2s}
        .home-hero-skip:hover,.home-hero-replay:hover{border-color:var(--color-light-green);color:var(--color-light-green)}
        .home-hero-skip:focus-visible,.home-hero-replay:focus-visible{outline:2px solid var(--color-light-green);outline-offset:2px}

        /* ---------- shared ---------- */
        .hv{--hv-forest:var(--color-light-green);--hv-seafoam:var(--color-light-green);--hv-ocean:var(--color-ocean);--hv-emerald:var(--color-dark-green);--hv-line:rgba(0,70,65,.16)}
        .hv-dark{--hv-line:rgba(70,185,70,.22);color:#fff}
        .hv-eyebrow{letter-spacing:.18em;text-transform:uppercase;color:var(--hv-ocean)}
        .hv-who{font-size:1.2rem;letter-spacing:.16em;text-transform:uppercase;color:var(--hv-ocean)}
        .hv-dark .hv-who{color:var(--hv-seafoam)}
        .hv-link{display:inline-flex;align-items:center;gap:.8rem;color:var(--hv-ocean);text-transform:uppercase;transition:color .2s}
        .hv-link:hover{color:var(--hv-forest)}
        .hv-arrow{display:inline-block;flex:none;width:1.6em;height:.64em;fill:currentColor;transition:transform .3s}
        .hv-arrow.dn{transform:rotate(90deg)}
        a:hover .hv-arrow{transform:translateX(.6rem)}
        a:hover .hv-arrow.dn{transform:rotate(90deg) translateX(.4rem)}
        .hv-card{background:#fff;border:1px solid var(--hv-line);transition:border-color .3s,transform .3s,background .3s}
        .hv-spot{background-image:radial-gradient(26rem circle at var(--x,50%) var(--y,50%),rgba(70,185,70,.10),transparent 65%)}
        .hv-ico{width:4.4rem;height:4.4rem;stroke:var(--hv-forest);fill:none;stroke-width:1.6}
        .hv-draw *{stroke-dasharray:1;stroke-dashoffset:1;transition:stroke-dashoffset 1.3s ease}
        .hv-draw.go *{stroke-dashoffset:0}
        .hv-sq{list-style:none;display:flex;flex-direction:column;gap:1.2rem}
        .hv-sq li{display:flex;gap:1.2rem;align-items:flex-start}
        .hv-sq li::before{content:"";flex:none;width:.7rem;height:.7rem;background:var(--hv-forest);margin-top:.55em;margin-top:calc((1lh - .7rem) / 2)}
        .hv-btn{justify-content:center;text-align:center;padding-top:1rem;padding-bottom:1rem}
        .hv-btn span{line-height:1.2}
        @media (min-width:1280px){.hv-btn{padding-top:1.3rem;padding-bottom:1.3rem}}
        .hv-chips{display:flex;flex-wrap:wrap;gap:1rem}
        .hv-chip{cursor:pointer;padding:1.1rem 1.8rem;border:1px solid var(--hv-line);background:#fff;color:var(--color-gray-2);transition:all .2s}
        .hv-chip:hover{border-color:var(--hv-forest);color:#000}
        .hv-chip[aria-selected=true]{background:var(--hv-forest);border-color:var(--hv-forest);color:#000}
        .hv-chip:focus-visible,.hv-tab:focus-visible,.hv-ctab:focus-visible,.hv-mnode:focus-visible{outline:2px solid #000;outline-offset:2px}
        .hv-hint{display:inline-flex;align-items:center;justify-content:center;width:1.8rem;height:1.8rem;border:1.5px solid var(--color-light-green);color:var(--color-light-green);font-size:1.1rem;font-weight:800;font-style:normal;border-radius:50%;margin-left:.6rem;position:relative;cursor:help;vertical-align:.1rem;text-decoration:none}
        .hv-tip{position:absolute;bottom:2.8rem;right:-1.2rem;width:30rem;max-width:75vw;background:#fff;color:#000;font-size:1.3rem;font-weight:500;line-height:1.45;padding:1.4rem 1.6rem;opacity:0;visibility:hidden;transform:translateY(.6rem);transition:all .2s;z-index:30;text-align:left;text-transform:none;letter-spacing:0;box-shadow:0 1rem 3rem rgba(0,0,0,.25)}
        .hv-hint:hover .hv-tip,.hv-hint:focus .hv-tip,.hv-hint.open .hv-tip{opacity:1;visibility:visible;transform:none}

        /* ---------- 02 Trust ---------- */
        .hv-tgrid{display:grid;grid-template-columns:repeat(2,1fr);border-top:1px solid var(--hv-line);border-left:1px solid var(--hv-line);background:#fff}
        .hv-tcell{padding:2.8rem 2.2rem;border-right:1px solid var(--hv-line);border-bottom:1px solid var(--hv-line)}
        @media (min-width:768px){.hv-tgrid{grid-template-columns:repeat(3,1fr)}}
        @media (min-width:1280px){.hv-tgrid{grid-template-columns:repeat(5,1fr)}}
        .hv-marquee{overflow:hidden;-webkit-mask-image:linear-gradient(90deg,transparent,#000 10%,#000 90%,transparent);mask-image:linear-gradient(90deg,transparent,#000 10%,#000 90%,transparent)}
        .hv-marquee-track{display:flex;align-items:center;width:max-content;animation:hvTick 40s linear infinite}
        .hv-marquee:hover .hv-marquee-track{animation-play-state:paused}
        .hv-marquee-item{flex:none;padding-right:8rem}
        .hv-marquee-item img{display:block;height:4rem;width:auto;max-width:none;object-fit:contain}
        @media (min-width:1280px){.hv-marquee-item img{height:5.5rem}}
        @media (max-width:767px){.hv-marquee-track{animation-duration:18s}} /* logos move faster on mobile */
        @keyframes hvTick{to{transform:translateX(-50%)}}

        /* ---------- 03 Who we build for ---------- */
        .hv-aud{display:grid;grid-template-columns:1fr;gap:1.8rem;align-items:stretch}
        @media (min-width:768px){.hv-aud{grid-template-columns:repeat(2,1fr)}}
        @media (min-width:1280px){.hv-aud{grid-template-columns:repeat(4,1fr)}}
        .hv-acard{display:flex;flex-direction:column;gap:1.6rem;padding:3.2rem 2.8rem;height:100%}
        .hv-acard:hover{border-color:var(--hv-forest);transform:translateY(-.6rem);background-color:var(--color-light-gray-3)}
        .hv-proof{padding-top:1.4rem;border-top:1px solid var(--hv-line)}
        .hv-acard .hv-link{margin-top:auto;text-transform:none}
        .hv-link.hv-link-plain{text-transform:none}

        /* ---------- 04 Solutions (tabs styled like the data-centers-in-india city tabs) ---------- */
        .hv-tabs{display:grid;grid-template-columns:1fr;gap:3rem}
        .hv-tablist{display:flex;flex-wrap:nowrap;gap:2.2rem;overflow-x:auto;scroll-behavior:smooth;scrollbar-width:none}
        .hv-tablist::-webkit-scrollbar{display:none}
        .hv-tab{position:relative;flex:none;cursor:pointer;display:flex;align-items:center;justify-content:space-between;gap:1.6rem;padding:.8rem 0;background:transparent;border:0;color:#000;text-align:left;transition:color .3s}
        .hv-tab::before{content:"";position:absolute;left:0;top:0;width:0;height:.5rem;background:var(--color-light-green);transition:width .4s}
        .hv-tab:not([aria-selected=true]):hover::before{width:100%}
        .hv-tab[aria-selected=true]::before{width:100%} /* same as the data-centers-in-india tabs: active bar full; a new one grows in .4s */
        .hv-tab:hover,.hv-tab[aria-selected=true]{color:var(--color-light-green)}
        .hv-tab-arrow{display:none;flex:none;stroke:#000;transition:stroke .3s}
        .hv-tab:hover .hv-tab-arrow,.hv-tab[aria-selected=true] .hv-tab-arrow{stroke:var(--color-light-green)}
        .hv-tab:hover .hv-tab-arrow{animation:horizontalwobble 1s ease infinite}
        .hv-panel{display:none;grid-template-columns:1fr;gap:3rem}
        .hv-panel.on{display:grid}
        .hv-panel.hv-fade{animation:hvFade 1.2s ease}
        @keyframes hvFade{from{opacity:0;transform:translateY(1rem)}to{opacity:1;transform:none}}
        .hv-pimg{margin:0;overflow:hidden;background:linear-gradient(160deg,var(--color-ocean),var(--color-dark-green))}
        .hv-pimg img{display:block;height:auto}
        .hv-pimg figcaption{background:linear-gradient(180deg,transparent,rgba(0,0,0,.55))}
        .hv-cimg img.broken,.hv-fimg img.broken{display:none}
        @media (min-width:768px){
            .hv-tab{padding:1.5rem 0;width:100%}
            .hv-tabs{grid-template-columns:24rem 1fr;gap:4rem;align-items:start}
            .hv-tablist{display:block;overflow:visible}
        }
        @media (min-width:1024px){
            .hv-tabs{grid-template-columns:30rem 1fr;gap:5rem}
            .hv-tab-arrow{display:block}
            .hv-panel{grid-template-columns:1fr 1.1fr;gap:4rem;align-items:start}
        }
        @media (min-width:1280px){
            .hv-tab{padding:2.72rem 3rem}
            .hv-tname{font-size:2.4rem}
        }

        /* ---------- 05 Deployment speed ---------- */
        .hv-ladder{display:grid;grid-template-columns:repeat(2,1fr);gap:1.8rem;align-items:end}
        @media (min-width:1024px){.hv-ladder{grid-template-columns:repeat(4,1fr)}}
        .hv-rung{opacity:.3;transition:opacity .5s}
        .hv-rung.lit{opacity:1}
        .hv-rico{display:block;fill:none;stroke:var(--hv-forest);stroke-width:1.6;margin-bottom:1.8rem;transition:transform .5s}
        .hv-rung.lit .hv-rico{transform:translateY(-.4rem)}
        @media (max-width:767px){.hv-rung:first-child .hv-rico{width:5.6rem!important;height:5.6rem!important}} /* mobile: Racks icon same size as Dedicated hall */
        .hv-bar{height:1.6rem;background:var(--hv-forest);transform-origin:left;transform:scaleX(0);transition:transform 1s cubic-bezier(.2,.7,.2,1)}
        .hv-rung.lit .hv-bar{transform:scaleX(1)}
        .hv-rung:nth-child(2) .hv-bar{transition-delay:.2s}.hv-rung:nth-child(3) .hv-bar{transition-delay:.4s}.hv-rung:nth-child(4) .hv-bar{transition-delay:.6s}
        .hv-k{letter-spacing:.14em;color:var(--hv-ocean)}
        .hv-speedrow{display:flex;flex-wrap:wrap;align-items:center;gap:2.8rem;padding-top:4rem;border-top:1px solid var(--hv-line)}
        .hv-big{font-size:8rem;line-height:.9;letter-spacing:-.04em;color:var(--hv-forest)}
        @media (min-width:1280px){.hv-big{font-size:12rem}}
        .hv-speedrow.in .hv-big{animation:hvPop .7s cubic-bezier(.2,.7,.2,1) both}
        @keyframes hvPop{0%{transform:scale(.6);opacity:0}60%{transform:scale(1.12)}100%{transform:scale(1);opacity:1}}
        .hv-speedtxt{max-width:38rem}
        @media (min-width:1024px){.hv-speedcta{margin-left:auto}}

        /* ---------- 07 Campuses ---------- */
        .hv-camp{display:grid;grid-template-columns:1fr;gap:2.8rem}
        @media (min-width:1024px){.hv-camp{grid-template-columns:1.25fr 1fr}}
        .hv-mapbox{position:relative;min-height:40rem;border:1px solid var(--color-grey-2);background:radial-gradient(circle at 40% 50%,var(--color-grey-1),#fff 75%)}
        @media (min-width:1280px){.hv-mapbox{min-height:52rem}}
        .hv-mapbox svg{position:absolute;inset:0;width:100%;height:100%}
        .hv-india{fill:#EEF8ED;stroke:var(--hv-emerald);stroke-opacity:.35;stroke-width:1;stroke-linejoin:round}
        @media (max-width:1023px){.hv-mapbox{min-height:0;aspect-ratio:600/560}}
        .hv-mnode{cursor:pointer;outline:none}
        .hv-mnode .core{fill:var(--hv-forest);transition:r .2s}
        .hv-mnode.edge .core{fill:var(--hv-seafoam)}
        .hv-mnode.up .core{fill:#fff;stroke:var(--hv-seafoam);stroke-width:1.5}
        .hv-mnode .pulse{fill:none;stroke:var(--hv-forest);opacity:.6;animation:hvPulse 2.6s infinite}
        @keyframes hvPulse{from{r:6;opacity:.7}to{r:26;opacity:0}}
        .hv-mnode text{fill:var(--color-gray-2);font-size:12px;font-family:var(--font-secondary-bold)}
        .hv-mnode:hover .core{r:9}
        .hv-mnode.edge:hover .core,.hv-mnode.up:hover .core{r:7}
        .hv-mnode.sel .core{stroke:#000;stroke-width:2.5}
        .hv-mnode.sel text{fill:#000}
        .hv-mapleg{position:absolute;right:1.6rem;top:1.4rem;display:flex;flex-wrap:wrap;gap:1.6rem;font-size:1.2rem;color:var(--color-gray-2)}
        .hv-mapleg i{display:inline-block;border-radius:50%;margin-right:.6rem;vertical-align:-.1rem}
        /* Phones: small one-line legend at the top, map moved down below it (no overlap); bigger city labels */
        @media (max-width:767px){
            .hv-mapleg{top:1rem;right:auto;left:1.2rem;flex-wrap:nowrap;gap:1.2rem;font-size:1rem;line-height:1.4rem}
            .hv-mapleg i{width:.8rem!important;height:.8rem!important;margin-right:.4rem}
            .hv-mapleg span:first-child i{width:1rem!important;height:1rem!important}
            .hv-mapbox svg{top:2.8rem;height:calc(100% - 2.8rem)}
            .hv-mnode text{font-size:17px}
        }
        .hv-cityp,.hv-cityp-sizer{display:flex;flex-direction:column;gap:1rem;padding:0 2.6rem 1.6rem;height:100%}
        .hv-cityp[hidden]{display:none}
        /* All city panels share one fixed height: the invisible sizer (longest content of all cities) and the visible
           panel sit in the same grid cell, so DC1-only cities (Noida, Kochi …) are the same size as Mumbai/Hyderabad. */
        .hv-citypanels{display:grid}
        .hv-citypanels > *{grid-area:1/1}
        .hv-cityp-sizer{visibility:hidden;pointer-events:none}
        /* Fixed height only on desktop (map + panel side by side, 1024px+). Mobile/tablet: panel height follows its content. */
        @media (max-width:1023px){.hv-cityp-sizer{display:none}}

        /* 08 Stories of leaders: original section, original line heights and original animation logic.
           Only the "Customer stories" heading is added on top. */
        .hv-stories-head{margin-bottom:4rem}
        @media (min-width:1280px){.hv-stories-head{margin-bottom:5.6rem}}
        /* Original heights (h-[70rem] md:h-[103rem] lg:h-[120rem] xl:h-[auto]) plus the measured height of the
           added heading block: 12.4rem on phones, 8.4rem on tablets. Desktop stays auto. */
        /* Phones only: tighter heading lines (6.8rem -> 4.4rem) so the section can be sized to its content with no empty
           space under the button after the animation. home.v12.js measures the real line spacing (leadShift) and moves
           the zoomed video by the same amount, so the animation and its end position are unchanged. Heights measured in Chrome. */
        @media (max-width:767px){#animatedText > span{line-height:4.4rem}}
        @media (max-width:479px){.hv-stories{height:66rem}}
        @media (min-width:480px) and (max-width:767px){.hv-stories{height:62rem}}
        @media (min-width:768px) and (max-width:1023px){.hv-stories{height:calc(103rem + 8.4rem)}}
        @media (min-width:1024px) and (max-width:1279px){.hv-stories{height:calc(120rem + 8.4rem)}}

        /* 11 Resources: on mobile the next section (Life at CtrlS) has the same grey background and its own top padding,
           so drop the bottom padding here to avoid a double gap. */
        @media (max-width:767px){#resources{padding-bottom:0}}
        /* City panel (11 Dec 2026 layout): the image fills most of the panel (34rem on desktop, 3:2 below 1024px),
           one capacity line per city, button at the bottom. City images: 1200x800, building inside the centre. */
        .hv-cimg{flex:0 0 auto;height:34rem;margin:0 -2.6rem .4rem;overflow:hidden;background:linear-gradient(150deg,var(--color-ocean),var(--color-dark-green) 60%,#000)}
        @media (max-width:1023px){.hv-cimg{height:auto;aspect-ratio:3/2}}
        .hv-cimg img,.hv-fimg img{display:block;width:100%;height:100%;object-fit:cover;object-position:center}
        .hv-rows{min-height:6.4rem}
        .hv-cityp table,.hv-cityp-sizer table{width:100%;border-collapse:collapse}
        .hv-cityp td,.hv-cityp-sizer td{padding:.6rem 0;border-bottom:1px solid var(--color-grey-1)}
        .hv-cityp td:last-child,.hv-cityp-sizer td:last-child{text-align:right;white-space:nowrap;padding-left:1.2rem;color:var(--hv-forest)}
        .hv-citycta{margin-top:auto;padding-top:1rem}

        /* AI flagship carousel: image left (2:1), text right; progress bars + arrows below; one slide at a time */
        .hv-fview{overflow:hidden}
        .hv-ftrack{display:flex;transition:transform .7s cubic-bezier(.65,0,.35,1)}
        .hv-fslide{flex:0 0 100%;display:grid;grid-template-columns:1fr;color:inherit;text-decoration:none;background:#fff radial-gradient(42rem circle at 85% 50%,rgba(70,185,70,.10),transparent 65%)}
        @media (min-width:768px){.hv-fslide{grid-template-columns:1.45fr 1fr}}
        .hv-fimg{aspect-ratio:2/1;overflow:hidden;background:linear-gradient(150deg,var(--color-ocean),var(--color-dark-green) 60%,#000)}
        .hv-fimg img{transition:transform .6s ease}
        .hv-fslide:hover .hv-fimg img{transform:scale(1.03)}
        .hv-ftext{display:flex;flex-direction:column;justify-content:center;padding:2.4rem}
        @media (min-width:1280px){.hv-ftext{padding:3.6rem 4rem}}
        .hv-fslide:hover .hv-link{color:var(--hv-forest)}
        .hv-fctl{display:flex;justify-content:space-between;align-items:center;margin-top:1.6rem}
        .hv-fdots{display:flex;gap:1rem}
        .hv-fdots button{cursor:pointer;width:4.4rem;height:.4rem;padding:0;border:0;background:var(--color-grey-2);position:relative;overflow:hidden}
        .hv-fdots button i{position:absolute;inset:0;width:0;background:var(--hv-forest)}
        .hv-fdots button[aria-current="true"] i{width:100%;transition:width var(--hvdur,5s) linear}
        .hv-fdots button.done i{width:100%}
        .hv-farrows{display:flex;gap:1rem}
        .hv-farrows button{cursor:pointer;width:4.6rem;height:4.6rem;display:grid;place-items:center;background:transparent;border:1.5px solid #000;color:#000;transition:background .2s,color .2s,border-color .2s}
        .hv-farrows button:hover{background:var(--hv-forest);border-color:var(--hv-forest);color:#fff}
        .hv-farrows svg{width:2rem;height:.8rem;fill:currentColor}
        .hv-fdots button:focus-visible,.hv-farrows button:focus-visible{outline:2px solid #000;outline-offset:3px}
        @media (prefers-reduced-motion:reduce){.hv-ftrack,.hv-fdots button[aria-current="true"] i,.hv-fimg img{transition:none}}

        /* ---------- 06 Seven things + lab ---------- */
        .hv-sevcopy{padding:3.6rem}
        .hv-sevcopy[hidden]{display:none}
        .hv-ctabs{display:flex;border-bottom:1px solid var(--hv-line)}
        .hv-ctab{cursor:pointer;padding:1.4rem 2.4rem;background:transparent;border:0;border-bottom:3px solid transparent;margin-bottom:-1px;color:var(--color-grey-8)}
        .hv-ctab.on{color:#000;border-bottom-color:var(--hv-forest)}
        .hv-aibox{border:1px solid rgba(70,185,70,.22);border-top:0;background:radial-gradient(ellipse at 20% 0%,rgba(0,70,65,.55),#000 60%);padding:2.6rem 2rem}
        .hv-lab{border:1px solid rgba(70,185,70,.22);border-top:0;background:#000;padding:2.4rem 2rem}
        @media (min-width:768px){.hv-aibox,.hv-lab{padding:2.6rem 3rem}}
        .hv-aibox[hidden],.hv-lab[hidden]{display:none}
        .hv-ai-chips{display:flex;flex-wrap:wrap;gap:.8rem;margin-top:1.6rem}
        .hv-ai-chip{cursor:pointer;padding:.8rem 1.3rem;font-size:1.3rem;border:1px solid rgba(70,185,70,.22);background:transparent;color:var(--color-grey-2);transition:all .2s}
        .hv-ai-chip:hover{border-color:var(--hv-forest);color:#fff}
        .hv-ai-chip.on{background:var(--hv-forest);border-color:var(--hv-forest);color:#000}
        .hv-ai-chip:focus-visible{outline:2px solid #fff}
        .hv-ai-slider{margin-top:1.8rem}
        .hv-ai-shead{display:flex;justify-content:space-between;align-items:center;gap:1.6rem;flex-wrap:wrap}
        .hv-ai-shead label{font-size:1.3rem;color:var(--color-grey-9)}
        .hv-ai-lk{font-size:1.2rem;color:var(--color-grey-2);display:flex;align-items:center;gap:.8rem}
        .hv-ai-lk i{width:0;height:1.4rem;border-left:2px dashed rgba(255,255,255,.6)}
        .hv-ai-trk{position:relative;height:3rem;margin-top:1rem}
        .hv-ai-track{position:absolute;left:0;right:0;top:.4rem;height:2.2rem;display:flex}
        .hv-ai-band{position:relative;height:100%;overflow:hidden}
        .hv-ai-band span{position:absolute;top:50%;left:.8rem;transform:translateY(-50%);font-size:1.05rem;color:#fff;opacity:.9;white-space:nowrap}
        .hv-ai-fill{position:absolute;left:0;top:.4rem;height:2.2rem;background:var(--color-light-green);opacity:.55;transition:width .45s cubic-bezier(.2,.7,.2,1)}
        .hv-ai-mark{position:absolute;top:0;height:3rem;border-left:2px dashed rgba(255,255,255,.55)}
        .hv-ai-trk input{position:absolute;inset:0;width:100%;height:3rem;margin:0;-webkit-appearance:none;appearance:none;background:transparent;cursor:pointer}
        .hv-ai-trk input::-webkit-slider-runnable-track{background:transparent;height:3rem}
        .hv-ai-trk input::-moz-range-track{background:transparent}
        .hv-ai-trk input::-webkit-slider-thumb{-webkit-appearance:none;width:2.2rem;height:3rem;background:#fff;border:3px solid var(--color-light-green);box-shadow:0 2px 8px rgba(0,0,0,.5)}
        .hv-ai-trk input::-moz-range-thumb{width:1.6rem;height:2.4rem;background:#fff;border:3px solid var(--color-light-green);border-radius:0}
        .hv-ai-trk input:focus-visible{outline:2px solid #fff;outline-offset:3px}
        .hv-ai-scale{display:flex;justify-content:space-between;margin-top:.4rem;font-size:1.2rem;color:var(--color-grey-9)}
        .hv-ai-grid{display:grid;grid-template-columns:1fr;gap:1.8rem;margin-top:1.8rem}
        .hv-ai-right{display:grid;grid-template-columns:1fr;gap:1.8rem;align-items:stretch}
        @media (min-width:1024px){.hv-ai-grid{grid-template-columns:28rem 1fr}.hv-ai-right{grid-template-columns:1fr 2fr}}
        .hv-ai-rackwrap{display:grid;grid-template-columns:7.8rem 1fr;grid-template-rows:auto auto 1fr;column-gap:1.8rem;row-gap:.4rem;align-items:start;padding:1.8rem;border:1px solid rgba(70,185,70,.22);background:#000}
        .hv-ai-rack{grid-column:1;grid-row:1/4;width:7.8rem;height:16rem;padding:.6rem;border:2px solid rgba(70,185,70,.6);display:flex;flex-direction:column-reverse;gap:.3rem}
        .hv-ai-unit{flex:1;display:flex;align-items:center;gap:.4rem;padding:0 .5rem;border:1px solid rgba(70,185,70,.2);transition:all .3s}
        .hv-ai-unit i{width:.4rem;height:.4rem;background:rgba(70,185,70,.27)}
        .hv-ai-unit.on{border-color:var(--hv-forest);background:rgba(70,185,70,.18)}
        .hv-ai-unit.on i{background:var(--hv-forest);animation:hvBlink 1.4s infinite}
        .hv-ai-unit.on i:nth-child(2){animation-delay:.3s}.hv-ai-unit.on i:nth-child(3){animation-delay:.6s}
        @keyframes hvBlink{50%{opacity:.25}}
        .hv-ai-kw{font-size:4.4rem;line-height:1;letter-spacing:-.03em}
        .hv-ai-kw small{font-size:1.7rem;color:var(--hv-forest);margin-left:.6rem}
        .hv-ai-kwl{font-size:1.3rem;color:var(--color-grey-9)}
        .hv-ai-wl{font-size:1.5rem;margin-top:.8rem}
        .hv-ai-wd{font-size:1.3rem;color:var(--color-grey-2)}
        .hv-ai-cool{display:flex;flex-direction:column;align-items:flex-start;gap:1rem;padding:1.8rem;border:1px solid rgba(70,185,70,.22)}
        .hv-ai-cool svg{width:3.8rem;height:3.8rem;fill:none;stroke:var(--hv-forest);stroke-width:2.2;flex:none}
        .hv-ai-cool h4{font-size:1.7rem;line-height:1.25}
        .hv-ai-cool p{font-size:1.4rem;color:var(--color-grey-2)}
        .hv-ai-cmp{display:grid;grid-template-columns:1fr;gap:1.8rem}
        @media (min-width:768px){.hv-ai-cmp{grid-template-columns:1fr 1fr}}
        .hv-ai-res{border:2px solid rgba(70,185,70,.22);padding:1.8rem;transition:all .35s}
        .hv-ai-res .hv-who{color:var(--color-grey-9)}
        .hv-ai-res .v{font-size:2rem;margin-top:.8rem}
        .hv-ai-res p.font-secondary{font-size:1.4rem;color:var(--color-grey-2);margin-top:.6rem}
        .hv-ai-res.ok{border-color:var(--hv-forest)}.hv-ai-res.ok .v{color:var(--hv-forest)}
        .hv-ai-res.warn{border-color:var(--color-light-green);border-style:dashed}.hv-ai-res.warn .v{color:var(--color-light-green)}
        .hv-ai-res.no{border-color:var(--color-grey-9);background:rgba(255,255,255,.05)}.hv-ai-res.no .v{color:var(--color-grey-2)}
        .hv-ai-src{grid-column:1/-1;font-size:1.2rem;color:var(--color-grey-9)}
        .hv-ai-src a{color:var(--color-light-green);text-decoration:underline}
        .hv-labhead{display:flex;justify-content:space-between;gap:2.4rem;align-items:flex-end;flex-wrap:wrap}
        .hv-labside{display:flex;flex-direction:column;align-items:flex-start;gap:1.2rem}
        .hv-instr{max-width:34rem}
        @media (min-width:1024px){.hv-labside{align-items:flex-end}.hv-instr{text-align:right}}
        #hvDrill.invite{animation:hvInvite 1.6s ease 3}
        @keyframes hvInvite{0%,100%{box-shadow:0 0 0 0 rgba(70,185,70,.6)}50%{box-shadow:0 0 0 1.2rem rgba(70,185,70,0)}}
        .hv-sides{display:grid;grid-template-columns:1fr;gap:1.6rem;margin-top:1.8rem}
        @media (min-width:1024px){.hv-sides{grid-template-columns:1fr 1fr}}
        .hv-side{display:flex;flex-direction:column;gap:1rem;padding:1.8rem;border:1px solid rgba(70,185,70,.22)}
        .hv-side h4{font-size:1.8rem}
        .hv-side .sub{font-size:1.4rem;color:var(--color-grey-2)}
        .hv-paths{flex:1;display:flex;flex-direction:column;gap:.6rem}
        .hv-prow{flex:1;display:flex;align-items:stretch;gap:.6rem}
        .hv-prow .pl{display:none;align-items:center;width:4.4rem;font-size:1.1rem;color:var(--color-grey-9);letter-spacing:.08em}
        @media (min-width:1024px){.hv-prow .pl{display:flex}}
        .hv-stage{flex:1;min-width:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:.4rem;padding:.8rem .4rem;border:1.5px solid var(--hv-forest);background:rgba(70,185,70,.08);transition:all .35s;text-align:center}
        .hv-stage svg{width:2.4rem;height:2.4rem;fill:none;stroke:var(--hv-forest);stroke-width:2.5}
        .hv-stage span{font-size:1.1rem;line-height:1.25}
        .hv-stage.off{border-color:var(--color-grey-8);background:transparent;opacity:.4;text-decoration:line-through}
        .hv-stage.off svg{stroke:var(--color-gray)}
        .hv-stage.active{border-color:var(--color-light-green);background:rgba(70,185,70,.22)}
        .hv-stage.active span::after{content:" · in use";color:var(--color-light-green)}
        .hv-srv{display:flex;align-items:center;gap:1.4rem;padding:1rem 1.4rem;border:2px solid var(--hv-forest);font-size:1.6rem;transition:all .35s}
        .hv-srv svg{width:3rem;height:3rem;fill:none;stroke:currentColor;stroke-width:2.5;flex:none}
        .hv-srv.on{color:var(--hv-forest)}
        .hv-srv.down{border-color:var(--color-red);color:var(--color-red);background:rgba(231,76,60,.12)}
        .hv-dfact{font-size:1.3rem;color:var(--color-grey-2);border-top:1px solid rgba(70,185,70,.22);padding-top:.8rem}
        .hv-dfact b{color:#fff;font-size:1.8rem;margin-right:.6rem}
        .hv-caption{font-size:1.6rem;color:#fff;margin-top:1.2rem}
        .hv-caption:empty{display:none}
        .hv-final-ctas{display:flex;flex-wrap:wrap;gap:1.2rem}
        @media (max-width:767px){.hv-cdiff{display:none}} /* "Check the difference" (AI-ready / Rated-4) hidden on mobile */
        #contact .hv-final-h{font-size:3.6rem;line-height:1.1}
        @media (min-width:768px){#contact .hv-final-h{font-size:5.6rem;line-height:1.08}}
        @media (min-width:1280px){#contact .hv-final-h{font-size:clamp(70px,5.5vw,80px);line-height:1.05}}

        /* ---------- 10 Certifications & awards: carousel (brand tokens only) ---------- */
        .hv-aw{width:100%;max-width:56rem}
        @media (min-width:1280px){.hv-aw{justify-self:end}}
        .hv-aw-view{overflow:hidden}
        .hv-aw-track{display:flex;transition:transform .5s cubic-bezier(.65,0,.35,1)}
        .hv-aw-tile{flex:0 0 100%;margin:0;aspect-ratio:819/516;overflow:hidden}
        .hv-aw-tile img{width:100%;height:100%;object-fit:cover;display:block}
        .hv-aw-dots{display:flex;gap:1rem;margin-top:1.8rem}
        .hv-aw-dots button{all:unset;cursor:pointer;width:2.8rem;height:.4rem;background:var(--color-grey-8, #d2d9d9);transition:background .3s}
        .hv-aw-dots button[aria-current=true]{background:var(--hv-forest)}
        .hv-aw-dots button:focus-visible{outline:2px solid #000;outline-offset:3px}

        /* ---------- 11 Resources ---------- */
        .hv-rgrid{display:grid;grid-template-columns:1fr;gap:1.8rem}
        .hv-rgrid[hidden]{display:none}
        @media (min-width:768px){.hv-rgrid{grid-template-columns:repeat(2,1fr)}}
        @media (min-width:1280px){.hv-rgrid{grid-template-columns:repeat(3,1fr)}}
        .hv-res{position:relative;overflow:hidden;display:flex;flex-direction:column;gap:1.2rem;min-height:21rem;padding:2.8rem;animation:hvResIn .5s ease both}
        .hv-res::before{content:"";position:absolute;left:0;top:0;height:.3rem;width:0;background:var(--hv-forest);transition:width .5s cubic-bezier(.2,.7,.2,1)}
        .hv-res:hover::before,.hv-res:focus-visible::before{width:100%}
        .hv-res:hover{border-color:var(--hv-forest);transform:translateY(-.4rem);background-color:var(--color-light-gray-3)}
        .hv-res .hv-link{margin-top:auto}
        /* card image (16:9 on top of every card, as in the 10 Dec 2026 handover) */
        .hv-rimg{position:relative;margin:-2.8rem -2.8rem 1rem;aspect-ratio:16/9;overflow:hidden;background:var(--color-grey-1)}
        .hv-rimg img{display:block;width:100%;height:100%;object-fit:cover;transition:transform .5s ease}
        .hv-res:hover .hv-rimg img{transform:scale(1.04)}
        .hv-rimg.book{background:radial-gradient(circle at 50% 62%,#EEF8ED,var(--color-grey-1) 80%)}
        .hv-rimg.book img{position:absolute;left:50%;top:50%;width:auto;height:86%;max-width:90%;object-fit:contain;transform:translate(-50%,-50%);filter:drop-shadow(0 1.2rem 1.8rem rgba(0,70,65,.22))}
        .hv-res:hover .hv-rimg.book img{transform:translate(-50%,-50%) scale(1.04)}
        .hv-rimg.ph{display:grid;place-items:center;background:linear-gradient(120deg,var(--color-dark-green),var(--color-ocean))}
        .hv-rimg.ph img{display:none}
        .hv-rimg.ph::after{content:attr(data-label);font-family:var(--font-secondary-bold);font-size:1.3rem;letter-spacing:.2em;text-transform:uppercase;color:#fff;opacity:.85}
        @keyframes hvResIn{from{opacity:0;transform:translateY(1.6rem)}to{opacity:1;transform:none}}

        @media (prefers-reduced-motion:reduce){
            .home-hero #heroH1 .w,.home-hero-lead,.home-hero-ctas{opacity:1;transform:none;animation:none}
            .home-hero-iline,.home-hero-shade{transition:none}
            .hv-marquee-track,.hv-mnode .pulse,.hv-ai-unit.on i,.hv-res,.hv-panel.hv-fade{animation:none}
            .hv-draw *{stroke-dashoffset:0!important;transition:none}
            .hv-rung{opacity:1!important;transform:none!important}
            .hv-aw-track{transition:none}
            .hv-rimg img{transition:none}
            .hv-bar{transform:scaleX(1)}
            .hv-tk-track{animation:none}
            .hv-tk-view{overflow-x:auto}
        }
    </style>
<?php }, 100);
?>
<?php include('header.php')?>
<?php
/* ------------------------------------------------------------------
 * CONTENT – edit figures and copy here.
 * ------------------------------------------------------------------ */
$hv_arrow   = '<svg class="fill-white group-hover:fill-white group-hover:animate-horizontalwobble w-[2.5rem] h-[0.8rem] desktop:w-[3.05rem] desktop:h-[1.15rem] shrink-0 mt-[-0.4rem]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32.6 13.1" aria-hidden="true"><path d="M32.6 13.1H0v-2h28.4l-7.7-9.9L22.3 0l10.3 13.1Z"></path></svg>';
$hv_arrow_dark = '<svg class="fill-black group-hover:fill-[var(--color-light-green)] group-hover:animate-horizontalwobble w-[2.5rem] h-[0.8rem] desktop:w-[3.05rem] desktop:h-[1.15rem] shrink-0 mt-[-0.4rem]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32.6 13.1" aria-hidden="true"><path d="M32.6 13.1H0v-2h28.4l-7.7-9.9L22.3 0l10.3 13.1Z"></path></svg>';

/* CtrlS half arrow for text links (same shape as the buttons); size follows the text. Down version for in-page links. */
$hv_half    = '<svg class="hv-arrow" viewBox="0 0 32.6 13.1" aria-hidden="true"><path d="M32.6 13.1H0v-2h28.4l-7.7-9.9L22.3 0l10.3 13.1Z"></path></svg>';
$hv_half_dn = '<svg class="hv-arrow dn" viewBox="0 0 32.6 13.1" aria-hidden="true"><path d="M32.6 13.1H0v-2h28.4l-7.7-9.9L22.3 0l10.3 13.1Z"></path></svg>';

/* News ticker (homepage only). Keep each line short. */
$hv_ticker = [
    'CPP Investments commits ₹7,000 crore to CtrlS',
    '₹5,500 crore financing for the Hyderabad campus',
    'Kolkata DC1: East India’s first Rated-4 datacenter',
    'Mumbai Datacenter Campus: Ready for AI',
];

/* Site button (same markup as the rest of the theme). $variant: primary | outline */
$hv_btn = function ($url, $label, $variant = 'primary', $external = false) use ($hv_arrow, $hv_arrow_dark) {
    $target = $external ? ' target="_blank" rel="noopener"' : '';
    $base = 'hv-btn inline-flex items-center cursor-pointer gap-1 px-[1rem] desktop:px-[1.5rem] pt-[1.2rem] pb-[0.8rem] desktop:pt-[1.6rem] desktop:pb-[1rem] transition-colors duration-300 desktop:text-lg';
    $span = 'block text-[1.2rem] leading-[1.2rem] ipad-portrait:text-lg md:text-sm xl:text-lg font-secondary-bold desktop:text-[1.4rem] desktop:leading-[1.8rem] shrink-0';
    if ($variant === 'outline') {
        return '<a href="' . esc_url($url) . '"' . $target . ' class="group border border-black hover:border-[var(--color-light-green)] text-black ' . $base . '"><span class="text-black group-hover:text-[var(--color-light-green)] transition-colors duration-300 ' . $span . '">' . esc_html($label) . '</span>' . $hv_arrow_dark . '</a>';
    }
    return '<a href="' . esc_url($url) . '"' . $target . ' class="group bg-light-green hover:bg-dark-green text-white ' . $base . '"><span class="text-white group-hover:text-white ' . $span . '">' . esc_html($label) . '</span>' . $hv_arrow . '</a>';
};

/* Section heading block: eyebrow + H2 (+ optional lead) */
$hv_head = function ($eyebrow, $title, $lead = '') {
    echo '<p class="hv-eyebrow font-secondary-bold text-sm mb-[1.8rem] fadeInUp">' . esc_html($eyebrow) . '</p>';
    echo '<h2 class="font-primary font-bold text-xl xl:text-5xl text-black xl:max-w-[90rem] fadeInUp" data-delay="0.2">' . esc_html($title) . '</h2>';
    if ($lead) {
        echo '<p class="font-secondary text-sm xl:text-lg text-[var(--color-gray-2)] xl:max-w-[80rem] mt-[2rem] fadeInUp" data-delay="0.4">' . esc_html($lead) . '</p>';
    }
};

$hero_stats = [
    ['value' => 370, 'unit' => 'MW',  'pre' => '',      'label' => 'live capacity'],
    ['value' => 4,   'unit' => 'GW+', 'pre' => '',      'label' => 'planned capacity'],
    ['value' => 19,  'unit' => '',    'pre' => '',      'label' => 'datacenters across 9 markets'],
    ['value' => 250, 'unit' => 'kW',  'pre' => 'Up to', 'label' => 'per server rack, built for AI', 'go' => 'Cooling',
     'hint' => 'The power and cooling available to a single server rack. AI runs on dense GPU servers that need far more power per rack than standard IT. CtrlS AI halls support up to 250 kW per rack with liquid and immersion cooling.'],
];
$hero_as_of = '19 Nov 2026';

$hv_trust = [['3/5', 'hyperscalers'], ['1/3', 'top banks'], ['6/10', 'top financial services'], ['4/5', 'top telecos'], ['60', 'of the Fortune 500']];

/* Client logos: files in /images/home/. Add more here when the approved logo files are uploaded. */
$hv_logos = [['jk-tyre.png', 'JK Tyre'], ['intel.png', 'Intel'], ['zoho.png', 'Zoho'], ['allcargo-logistics.png', 'Allcargo Logistics'], ['indiafirst-life.png', 'IndiaFirst Life'], ['gic-re.png', 'GIC Re'], ['kfintech.png', 'KFintech'], ['deccan-chronicle.png', 'Deccan Chronicle']];

$hv_audiences = [
    ['icon' => '<rect x="4" y="24" width="10" height="16"/><rect x="17" y="14" width="10" height="26"/><rect x="30" y="4" width="10" height="36"/>',
     'who' => 'Hyperscalers', 'h' => 'Capacity that moves with your roadmap.', 'proof' => 'Build-to-suit campuses · powered shells',
     'link' => "A Hyperscaler's Guide to Scaling in India", 'url' => 'whitepapers/a-hyperscalers-guide-to-scaling-in-india.pdf'],
    ['icon' => '<rect x="10" y="10" width="24" height="24"/><rect x="16" y="16" width="12" height="12"/><path d="M15 4v6M22 4v6M29 4v6M15 34v6M22 34v6M29 34v6M4 15h6M4 22h6M4 29h6M34 15h6M34 22h6M34 29h6"/>',
     'who' => 'Neoclouds & AI labs', 'h' => 'Density that makes every GPU count.', 'proof' => 'Liquid + immersion cooling · GPU as a Service',
     'link' => '30–100 kW Rack Planning for AI Workloads', 'url' => 'whitepapers/ai-rack-planning-30-100kw.pdf'],
    ['icon' => '<rect x="8" y="6" width="28" height="34"/><path d="M14 13h4M26 13h4M14 21h4M26 21h4M14 29h4M26 29h4M19 40v-6h6v6"/>',
     'who' => 'Enterprises', 'h' => 'Private AI on infrastructure you control.', 'proof' => 'GPU Private Cloud · 50% lower TCO',
     'link' => 'Cloud Optimization in the AI Era', 'url' => 'whitepapers/cloud-optimization-white-paper.pdf'],
    ['icon' => '<rect x="5" y="5" width="34" height="34"/><path d="M22 31s-8-7-8-13a8 8 0 0116 0c0 6-8 13-8 13z"/><circle cx="22" cy="18" r="3"/>',
     'who' => 'Regulated & sovereign', 'h' => 'Sovereign AI, with data kept in India.', 'proof' => 'In-India campuses · 9-zone security',
     'link' => 'DPDP 2025: From Regulation to Infrastructure Execution', 'url' => 'whitepapers/dpdp-from-regulation-to-infrastructure-execution.pdf'],
];

$hv_solutions = [
    ['id' => 'colo', 'name' => 'Colocation', 'h' => 'Enterprise-grade colocation for always-on performance.',
     'items' => ['<b>Rack space</b> in Rated-4 halls', '<b>Caged racks</b> for controlled access', '<b>Dedicated hall or floor</b> as you grow'],
     'cta' => 'Explore colocation', 'url' => '/data-centers-in-india/colocation-services/', 'img' => 'colocation-home.jpg',
     'icon' => '<rect x="16" y="8" width="32" height="48"/><path d="M16 20h32M16 32h32M16 44h32"/><circle cx="22" cy="14" r="1.5"/><circle cx="22" cy="26" r="1.5"/><circle cx="22" cy="38" r="1.5"/><circle cx="22" cy="50" r="1.5"/>'],
    ['id' => 'hyper', 'name' => 'Hyperscale', 'h' => 'Hyperscale campuses built for the AI era.',
     'items' => ['<b>Build-to-suit</b> campuses', '<b>Powered shells</b> ready for fit-out', '<b>Dedicated buildings</b> to your spec'],
     'cta' => 'Explore hyperscale', 'url' => '/data-centers-in-india/hyperscale/', 'img' => 'hyperscale-home.jpg',
     'icon' => '<rect x="6" y="26" width="16" height="30"/><rect x="24" y="12" width="16" height="44"/><rect x="42" y="20" width="16" height="36"/><path d="M4 56h56M10 32h8M10 40h8M28 18h8M28 26h8M28 34h8M46 26h8M46 34h8"/>'],
    ['id' => 'edge', 'name' => 'Edge Datacenters', 'h' => "Intelligence closer to where it's needed.",
     'items' => ['<b>Live:</b> Lucknow, Patna, Ahmedabad', '<b>Upcoming:</b> Bhubaneswar, Bhopal, Kochi', 'Low-latency capacity for Tier-2 India'],
     'cta' => 'Explore edge datacenters', 'url' => '/edge-data-centers-india/', 'img' => 'edge-dc-home.jpg',
     'icon' => '<path d="M32 60S12 38 12 24a20 20 0 0140 0c0 14-20 36-20 36z"/><rect x="24" y="14" width="16" height="20"/><path d="M24 21h16M24 28h16"/>'],
    ['id' => 'ms', 'name' => 'Managed Services', 'h' => 'Operate smarter with AI-ready managed services.',
     'items' => ['<b>Accelerated Cloud Platform (ACP)</b>: one platform for GPU, cloud and AI infrastructure', '<b>GPU Private Cloud</b>: dedicated, fully isolated GPU infrastructure', '<b>Neutrino</b>: build and scale enterprise AI agents', '<b>Cloud Optimize</b>: lower cloud costs, stronger governance', '<b>Cybersecurity as a Service</b>: 24x7 managed SOC'],
     'cta' => 'Explore managed services', 'url' => '/managed-services/', 'img' => 'managed-services-home.jpg',
     'icon' => '<rect x="6" y="10" width="52" height="34"/><path d="M24 54h16M32 44v10M20 28l8 8 16-16"/>'],
    ['id' => 'conn', 'name' => 'Connectivity', 'h' => 'Connect everything. Control everything.',
     'items' => ['<b>Cloud, Metro, Campus and IX Connect</b>', '<b>Oracle Cloud and Google Cloud Interconnect</b>', '<b>Internet bandwidth</b> and Google VPP'],
     'cta' => 'Explore connectivity', 'url' => '/network-connectivity-services/', 'img' => 'connectivity-home.jpg',
     'icon' => '<circle cx="12" cy="32" r="6"/><circle cx="52" cy="14" r="6"/><circle cx="52" cy="50" r="6"/><circle cx="32" cy="32" r="4"/><path d="M18 32h10M36 30l11-12M36 34l11 12"/>'],
];

$hv_rungs = [
    ['size' => 4.4, 'w' => 25,  'k' => '01', 'h' => 'Racks & cages', 'p' => 'Rack space and caged racks to start fast.',
     'icon' => '<rect x="22" y="12" width="20" height="40"/><path d="M22 22h20M22 32h20M22 42h20"/>'],
    ['size' => 5.6, 'w' => 50,  'k' => '02', 'h' => 'Dedicated hall or floor', 'p' => 'Your own hall, inside a Rated-4 building.',
     'icon' => '<rect x="6" y="20" width="12" height="32"/><rect x="20" y="20" width="12" height="32"/><rect x="34" y="20" width="12" height="32"/><rect x="48" y="20" width="12" height="32"/><path d="M2 56h60"/>'],
    ['size' => 6.8, 'w' => 75,  'k' => '03', 'h' => 'Powered shell', 'p' => 'Power and structure ready for your fit-out.',
     'icon' => '<path d="M6 56V22l26-12 26 12v34z"/><path d="M2 56h60M26 56V40h12v16"/>'],
    ['size' => 8,   'w' => 100, 'k' => '04', 'h' => 'Build-to-suit campus', 'p' => 'Dedicated buildings designed to your spec.',
     'icon' => '<rect x="4" y="30" width="16" height="26"/><rect x="22" y="14" width="18" height="42"/><rect x="42" y="22" width="18" height="34"/><path d="M2 56h60M27 22h8M27 30h8M27 38h8M47 30h8M47 38h8"/>'],
];

/* Map: x/y are real city positions on the India outline (600 x 560 viewBox, from the 9 Dec 2026 handover). t: dc | edge | up */
$hv_markets = [
    ['c' => 'Mumbai',      'x' => 143.8, 'y' => 328.8, 't' => 'dc',   'rows' => [['DC1, 2, 3, 4, 5, 6, 7', '213.8 MW']], 'img' => 'files/mumbai.jpg',    'url' => '/data-centers-in-india/mumbai/'],
    ['c' => 'Hyderabad',   'x' => 231.3, 'y' => 358.3, 't' => 'dc',   'rows' => [['DC1, 2, 3', '26.4 MW'], ['Chandan Valley (upcoming)', '612 MW'], ['Future City', '1.2 GW']], 'img' => 'files/hyd-dc.jpg', 'url' => '/data-centers-in-india/hyderabad/'],
    ['c' => 'Chennai',     'x' => 259.8, 'y' => 432.7, 't' => 'dc',   'rows' => [['Datacenter Park', '72 MW']],         'img' => 'files/Chennai-DC-1.jpg',  'url' => '/data-centers-in-india/chennai/'],
    ['c' => 'Bengaluru',   'x' => 216.9, 'y' => 434.6, 't' => 'dc',   'rows' => [['Bangalore DC1', '13 MW']],           'img' => 'files/Bengaluru-DC.jpg',  'url' => '/data-centers-in-india/bangalore/'],
    ['c' => 'Noida',       'x' => 213.7, 'y' => 165.8, 't' => 'dc',   'rows' => [['Noida DC1', '8 MW']],                'img' => 'files/Noida-DC1.jpg', 'pos' => 'center top',      'url' => '/data-centers-in-india/noida/'],
    ['c' => 'Kolkata',     'x' => 389.4, 'y' => 268.9, 't' => 'dc',   'rows' => [['Kolkata DC1', '16 MW']],             'img' => 'files/kolkata.jpg',    'url' => '/data-centers-in-india/kolkata/'],
    ['c' => 'Lucknow',     'x' => 270.7, 'y' => 195,   't' => 'edge', 'rows' => [['Lucknow Edge DC', '0.2 MW']]],
    ['c' => 'Patna',       'x' => 337.8, 'y' => 216.7, 't' => 'edge', 'rows' => [['Patna Edge DC1, DC2', '12.1 MW']],   'img' => 'files/patna.jpg'],
    ['c' => 'Ahmedabad',   'x' => 136.5, 'y' => 261.1, 't' => 'edge', 'rows' => [['Ahmedabad Edge DC', '9.2 MW']],      'img' => 'files/Ahmedabad-DC.jpg'],
    ['c' => 'Bhubaneswar', 'x' => 348.7, 'y' => 308.1, 't' => 'up',   'rows' => [['Edge DC', 'Upcoming']]],
    ['c' => 'Bhopal',      'x' => 214,   'y' => 257,   't' => 'up',   'rows' => [['Edge DC', 'Upcoming']]],
    ['c' => 'Kochi',       'x' => 195.8, 'y' => 487.1, 't' => 'up',   'rows' => [['Edge DC', 'Upcoming']]],
];

/* AI flagship campuses (carousel under the map). Images: 1600x800 campus banners in /files/. */
$hv_flagships = [
    ['who' => 'AI flagship · Mumbai',      'h' => 'Mumbai Datacenter Campus', 'p' => 'Up to 700 MW IT load · 12 datacenter buildings · access to 9 cable landing stations',
     'cta' => 'Explore Mumbai',     'url' => '/data-centers-in-india/mumbai/',    'img' => 'files/Mumbai-DC-Campus.jpg'],
    ['who' => 'AI flagship · Hyderabad 1', 'h' => 'Chandanvelly Campus',      'p' => '6 DC buildings · Up to 1.4 GW · upcoming',
     'cta' => 'Explore Hyderabad',  'url' => '/data-centers-in-india/hyderabad/', 'img' => 'files/Chandanvalley-Campus.jpg'],
    ['who' => 'AI flagship · Hyderabad 2', 'h' => 'Futurecity Campus',        'p' => 'Up to 1.2 GW IT load · designed PUE 1.2–1.32 · round-the-clock renewable power',
     'cta' => 'Explore Futurecity', 'url' => '/data-centers-in-india/hyderabad/', 'img' => 'files/Future-CIty-Campus.jpg'],
];

$hv_seven = [
    ['k' => 'Power', 'h' => 'Fault-tolerant power that never depends on a single path.', 'pts' => ['Rated-4 fault-tolerant design', 'Active N+N redundancy', 'Dual 220 kV GIS substations (Mumbai campus)']],
    ['k' => 'Cooling', 'h' => 'Cooling engineered for AI density.', 'pts' => ['Up to 250 kW per rack', 'Liquid and immersion cooling', 'Halls designed for high-density AI racks']],
    ['k' => 'Building', 'h' => 'The structure is the first layer of uptime.', 'pts' => ['Purpose-built Rated-4 buildings', "India's first datacenter with a solar façade", 'LEED Platinum-certified campuses']],
    ['k' => 'Location', 'h' => 'Where you build decides latency, risk and power.', 'pts' => ['Metro campuses in Mumbai, Hyderabad, Chennai, Noida, Bengaluru and Kolkata', 'Mumbai campus with access to 9 cable landing stations', 'Edge sites in Lucknow, Patna and Ahmedabad']],
    ['k' => 'Connectivity', 'h' => 'Carrier-neutral and cloud-adjacent.', 'pts' => ['Carrier-neutral campuses', 'Cloud, Metro, Campus and IX Connect', 'Oracle Cloud and Google Cloud Interconnect']],
    ['k' => 'Security', 'h' => 'Physical and operational security, audited.', 'pts' => ['9-zone physical security (Mumbai campus)', '24×7 NOC and SOC monitoring', '99.995% uptime architecture']],
    ['k' => 'Sustainability', 'h' => 'Growth that keeps the carbon bill in check.', 'pts' => ['Captive renewable power, efficient cooling and zero-waste practices', '<a class="hv-link hv-link-plain font-secondary-bold" href="#sustainability">See our sustainability roadmap below ' . $hv_half_dn . '</a>']],
];
?>

    <!-- News ticker (homepage only): fixed above the header, CSS-only; the list is printed twice for a seamless loop -->
    <div class="hv-ticker" aria-label="Latest news">
        <span class="hv-tk-tag font-secondary-bold">LATEST</span>
        <div class="hv-tk-view">
            <div class="hv-tk-track font-secondary">
                <?php foreach ([0, 1] as $copy) : foreach ($hv_ticker as $news) : ?><span<?= $copy ? ' aria-hidden="true"' : ''; ?>><?= esc_html($news); ?></span><?php endforeach; endforeach; ?>
            </div>
        </div>
        <a class="hv-tk-all font-secondary-bold" href="/newsroom/">All news <?= $hv_half; ?></a>
    </div>

    <!-- 01 · HERO -->
    <section id="hero" class="home-hero intro relative flex items-center overflow-hidden bg-black pt-[10rem] pb-[8rem] xl:pt-[12rem] xl:pb-[10rem]">
        <canvas id="hall" class="absolute inset-0 w-full h-full" aria-hidden="true"></canvas>
        <div class="home-hero-shade absolute inset-0"></div>

        <div class="relative z-[2] offset [--offsetspan:1] col [--colspan:18] xl:[--colspan:10] px-[2rem] lg:pl-[3rem]">

            <div id="heroIntro" class="relative min-h-[20rem] xl:min-h-[24rem]" aria-hidden="true">
                <div id="il1" class="home-hero-iline absolute left-0 top-0 text-white font-primary font-bold text-[2.6rem] ipad-portrait:text-3xl ipad-portrait:leading-[6rem] desktop:text-5xl desktop:leading-[8rem]">AI speaks in <span class="text-[var(--color-light-green)]">tokens.</span></div>
                <div id="il2" class="home-hero-iline absolute left-0 top-0 text-white font-primary font-bold text-[2.6rem] ipad-portrait:text-3xl ipad-portrait:leading-[6rem] desktop:text-5xl desktop:leading-[8rem]">Infrastructure speaks in <span class="text-[var(--color-light-green)]">megawatts.</span></div>
                <div id="il3" class="home-hero-iline absolute left-0 top-0 text-white font-primary font-bold text-[2.6rem] ipad-portrait:text-3xl ipad-portrait:leading-[6rem] desktop:text-5xl desktop:leading-[8rem]">At scale, both have to <span class="text-[var(--color-light-green)]">move together.</span></div>
            </div>

            <div id="heroFinal">
                <p class="home-hero-kicker font-secondary-bold text-sm mb-[2rem]">Asia's largest Rated-4 datacenter network</p>

                <h1 id="heroH1" class="text-white font-primary font-bold text-[2.6rem] ipad-portrait:text-3xl ipad-portrait:leading-[6rem] desktop:text-5xl desktop:leading-[8rem] xl:max-w-[90rem]">Powering the infrastructure behind <span class="text-[var(--color-light-green)]">intelligence.</span></h1>

                <p class="home-hero-lead text-sm lg:text-md xl:text-lg text-[#d2d9d9] font-secondary max-w-[67rem] mt-[2rem] xl:mt-[2.7rem]">Rated-4 datacenters and GPU cloud, engineered for AI density, so you can scale AI with confidence.</p>

                <div class="home-hero-ctas flex flex-wrap gap-[1.4rem] mt-[3rem] xl:mt-[3.5rem]">
                    <?= $hv_btn('/contact-us/', 'Talk to an AI infrastructure expert'); ?>

                    <a href="/data-centers-in-india/" class="group border border-white hover:border-[var(--color-light-green)] text-white inline-flex items-center cursor-pointer gap-1 px-[1rem] desktop:px-[1.5rem] pt-[1.2rem] pb-[0.8rem] desktop:pt-[1.6rem] desktop:pb-[1rem] transition-colors duration-300 desktop:text-lg"><span class="text-white block text-[1.2rem] leading-[1.2rem] ipad-portrait:text-lg md:text-sm xl:text-lg font-secondary-bold desktop:text-[1.4rem] desktop:leading-[1.8rem] group-hover:text-[var(--color-light-green)] transition-colors duration-300 shrink-0">Explore the campuses</span></a>
                </div>

                <div id="heroStats" class="home-hero-stats grid grid-cols-2 xl:grid-cols-4 mt-[4rem] xl:mt-[7rem]">
                    <!-- Skip intro (during the intro) and Replay intro (after it) share one spot: desktop far right, level with the "Figures as stated" line; tablet under the stats on the right -->
                    <button type="button" id="replayIntro" class="home-hero-replay absolute z-[4] font-secondary-bold text-sm px-[1.5rem] py-[0.9rem] cursor-pointer"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 3-6.7"></path><path d="M3 3v6h6"></path></svg>Replay intro</button>
                    <button type="button" id="skipIntro" class="home-hero-skip absolute z-[4] font-secondary-bold text-sm px-[1.5rem] py-[0.9rem] cursor-pointer">Skip intro</button>
                    <?php foreach ($hero_stats as $stat) : ?>
                    <div class="home-hero-stat pt-[2.8rem] pr-[2rem]<?= !empty($stat['go']) ? ' cursor-pointer' : ''; ?>"<?php if (!empty($stat['go'])) : ?> role="link" tabindex="0" data-go="<?= esc_attr($stat['go']); ?>"<?php endif; ?>>
                        <div class="home-hero-num text-white font-primary font-bold text-xl md:text-2xl">
                            <?php if (!empty($stat['pre'])) : ?><em class="home-hero-pre"><?= esc_html($stat['pre']); ?></em><?php endif; ?><span class="home-hero-cnt" data-v="<?= (int) $stat['value']; ?>"><?= (int) $stat['value']; ?></span><?php if (!empty($stat['unit'])) : ?><small class="home-hero-unit"><?= esc_html($stat['unit']); ?></small><?php endif; ?>
                        </div>
                        <div class="font-secondary text-sm xl:text-md text-[#d2d9d9] home-hero-lbl">
                            <?= esc_html($stat['label']); ?>
                            <?php if (!empty($stat['hint'])) : ?>
                            <span class="hv-hint" tabindex="0" role="button" aria-label="What does this mean?">i<span class="hv-tip" role="tooltip"><?= esc_html($stat['hint']); ?></span></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <p class="text-[1.2rem] text-[#99A0A0] mt-[1.8rem]">Figures as stated by CtrlS, <?= esc_html($hero_as_of); ?>.</p>
            </div>
        </div>

    </section>

    <!-- 02 · TRUST -->
    <section id="trust" class="hv stripe-bg py-[5rem] xl:py-[12rem]">
        <div class="offset [--offsetspan:1] col [--colspan:18] xl:[--colspan:10] px-[2rem] xl:px-[3rem]">
            <?php $hv_head('Trusted at scale', "India's most demanding workloads already run here."); ?>

            <div id="hvTrustGrid" class="hv-tgrid mt-[4rem] xl:mt-[5.6rem] fadeInUp" data-delay="0.2">
                <?php foreach ($hv_trust as $t) : ?>
                <div class="hv-tcell hv-spot">
                    <p class="hv-count font-primary font-bold text-xl xl:text-3xl text-[var(--color-light-green)]"><?= esc_html($t[0]); ?></p>
                    <p class="font-secondary text-sm xl:text-md text-[var(--color-gray-2)] mt-[1rem]"><?= esc_html($t[1]); ?></p>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="hv-marquee mt-[4rem] xl:mt-[5.6rem]" aria-label="Customers">
                <div class="hv-marquee-track">
                    <?php for ($loop = 0; $loop < 2; $loop++) : foreach ($hv_logos as $logo) : ?>
                    <div class="hv-marquee-item"<?= $loop ? ' aria-hidden="true"' : ''; ?>><img src="<?= $assets_url ?>/images/home/<?= esc_attr($logo[0]); ?>" alt="<?= $loop ? '' : esc_attr($logo[1]); ?>" loading="lazy"></div>
                    <?php endforeach; endfor; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- 03 · WHO WE BUILD FOR -->
    <section id="build" class="hv bg-[var(--color-grey-1)] py-[5rem] xl:py-[12rem]">
        <div class="offset [--offsetspan:1] col [--colspan:18] xl:[--colspan:10] px-[2rem] xl:px-[3rem]">
            <?php $hv_head('Who we build for', 'Four ways to scale AI with CtrlS.'); ?>

            <div class="hv-aud mt-[4rem] xl:mt-[5.6rem] fadeInUp" data-delay="0.2">
                <?php foreach ($hv_audiences as $i => $a) : ?>
                <?php $hv_pdf = substr($a['url'], -4) === '.pdf'; ?><a class="hv-card hv-acard hv-spot" href="<?= esc_url($hv_pdf ? $assets_url . '/' . $a['url'] : $a['url']); ?>"<?= $hv_pdf ? ' target="_blank" rel="noopener"' : ''; ?>>
                    <svg class="hv-ico hv-draw" viewBox="0 0 44 44" aria-hidden="true"><?= $a['icon']; ?></svg>
                    <p class="hv-who font-secondary-bold"><?= esc_html($a['who']); ?></p>
                    <h3 class="font-primary font-bold text-lg xl:text-xl text-black"><?= esc_html($a['h']); ?></h3>
                    <p class="hv-proof font-secondary text-sm text-[var(--color-gray-2)]"><?= esc_html($a['proof']); ?></p>
                    <span class="hv-link font-secondary-bold text-sm"><?= esc_html($a['link']); ?> <?= $hv_half; ?></span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 04 · SOLUTIONS -->
    <section id="solutions" class="hv stripe-bg py-[5rem] xl:py-[12rem]">
        <div class="offset [--offsetspan:1] col [--colspan:18] xl:[--colspan:10] px-[2rem] xl:px-[3rem]">
            <?php $hv_head('Solutions', 'Everything you need, from a rack to a campus.'); ?>

            <div id="hvSolTabs" class="hv-tabs mt-[4rem] xl:mt-[5.6rem] fadeInUp" data-delay="0.2">
                <div class="hv-tablist" role="tablist" aria-label="Solutions">
                    <?php foreach ($hv_solutions as $i => $s) : ?>
                    <button type="button" class="hv-tab" role="tab" id="hv-t-<?= esc_attr($s['id']); ?>" aria-controls="hv-p-<?= esc_attr($s['id']); ?>" aria-selected="<?= $i === 0 ? 'true' : 'false'; ?>" tabindex="<?= $i === 0 ? '0' : '-1'; ?>"><span class="hv-tname font-secondary text-md"><?= esc_html($s['name']); ?></span><svg class="hv-tab-arrow" width="3.4rem" height="1.3rem" viewBox="0 0 34 13" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M0 12H31L21.8525 1" stroke-width="2"></path></svg></button>
                    <?php endforeach; ?>
                </div>
                <div class="hv-panels">
                    <?php foreach ($hv_solutions as $i => $s) : ?>
                    <div class="hv-panel<?= $i === 0 ? ' on' : ''; ?>" role="tabpanel" id="hv-p-<?= esc_attr($s['id']); ?>" aria-labelledby="hv-t-<?= esc_attr($s['id']); ?>">
                        <div>
                            <h3 class="font-primary font-bold text-lg xl:text-xl text-black"><?= esc_html($s['h']); ?></h3>
                            <ul class="hv-sq font-secondary text-sm xl:text-md text-black mt-[2.4rem]">
                                <?php foreach ($s['items'] as $item) : ?><li><span><?= wp_kses($item, ['b' => []]); ?></span></li><?php endforeach; ?>
                            </ul>
                            <div class="mt-[3rem]"><?= $hv_btn($s['url'], $s['cta']); ?></div>
                        </div>
                        <figure class="hv-pimg relative">
                            <img src="<?= $assets_url ?>/images/home/<?= esc_attr($s['img']); ?>" alt="<?= esc_attr($s['h']); ?>" class="w-full" loading="lazy">
                            <figcaption class="absolute bottom-0 left-0 right-0 px-[2rem] py-[2rem] xl:px-[3rem] xl:py-[3rem]">
                                <p class="font-secondary-bold text-lg xl:text-xl text-white"><?= esc_html($s['name']); ?></p>
                            </figcaption>
                        </figure>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- 05 · DEPLOYMENT SPEED -->
    <section id="speed" class="hv bg-[var(--color-grey-1)] py-[5rem] xl:py-[12rem]">
        <div class="offset [--offsetspan:1] col [--colspan:18] xl:[--colspan:10] px-[2rem] xl:px-[3rem]">
            <?php $hv_head('Deployment speed', 'Deploy at the speed of AI demand.', 'Start with a rack. Scale to a campus. Same provider, same Rated-4 standard.'); ?>

            <div id="hvLadder" class="hv-ladder mt-[4rem] xl:mt-[6.4rem]">
                <?php foreach ($hv_rungs as $r) : ?>
                <div class="hv-rung">
                    <svg class="hv-rico hv-draw" style="width:<?= esc_attr($r['size']); ?>rem;height:<?= esc_attr($r['size']); ?>rem" viewBox="0 0 64 64" aria-hidden="true"><?= $r['icon']; ?></svg>
                    <div class="hv-bar" style="width:<?= (int) $r['w']; ?>%"></div>
                    <p class="hv-k font-secondary-bold text-sm mt-[1.8rem]"><?= esc_html($r['k']); ?></p>
                    <h3 class="font-primary font-bold text-lg xl:text-xl text-black mt-[0.6rem]"><?= esc_html($r['h']); ?></h3>
                    <p class="font-secondary text-sm xl:text-md text-[var(--color-gray-2)] mt-[1rem]"><?= esc_html($r['p']); ?></p>
                </div>
                <?php endforeach; ?>
            </div>

            <div id="hvSpeedRow" class="hv-speedrow mt-[4rem] xl:mt-[6.4rem]">
                <span class="hv-big font-primary font-bold">2X</span>
                <p class="font-secondary-bold text-md xl:text-[2.4rem] xl:leading-[3.4rem] text-black hv-speedtxt">faster delivery, from first conversation to ready capacity.</p>
                <div class="hv-speedcta"><?= $hv_btn('/contact-us/', 'Plan your deployment'); ?></div>
            </div>
        </div>
    </section>

    <!-- 07 · CAMPUSES + FOOTPRINT -->
    <section id="campuses" class="hv stripe-bg py-[5rem] xl:py-[12rem]">
        <div class="offset [--offsetspan:1] col [--colspan:18] xl:[--colspan:10] px-[2rem] xl:px-[3rem]">
            <?php $hv_head('Footprint', 'All 19 datacenters on one map, led by three AI flagships.'); ?>

            <div class="hv-camp mt-[4rem] xl:mt-[5.6rem]">
                <div id="hvMapBox" class="hv-mapbox">
                    <svg id="hvMap" viewBox="0 0 600 560" role="img" aria-label="CtrlS datacenter network across India">
                        <!-- India outline (DataMeet india-composite, simplified; from the 9 Dec 2026 handover). No connecting lines. -->
                        <path class="hv-india" aria-hidden="true" d="M215.9,45.8L222.1,46.2L222.5,44.6L226.0,44.7L227.4,41.7L236.3,39.2L237.2,37.4L240.0,38.4L245.0,37.2L247.3,39.6L248.7,38.7L250.8,43.2L255.5,43.8L256.4,46.9L258.8,44.3L262.1,46.0L260.1,48.1L258.8,56.1L256.7,59.3L252.1,60.7L252.2,63.2L247.6,63.7L249.2,67.4L246.0,71.4L237.7,72.0L240.9,77.8L238.0,78.0L238.5,82.2L241.2,85.3L246.0,85.5L244.8,88.7L248.3,94.3L246.1,97.0L243.9,96.4L239.0,100.2L236.0,97.8L235.3,94.0L229.8,96.9L231.3,101.3L236.0,106.1L234.7,109.4L237.0,112.8L235.0,114.5L235.9,117.9L237.9,118.3L241.1,115.4L246.3,122.9L249.2,124.3L253.4,123.8L259.3,127.4L259.0,130.5L272.0,136.3L261.4,144.9L262.0,147.5L259.4,150.2L260.3,154.3L257.8,156.0L256.7,160.9L263.8,165.6L264.6,163.2L274.9,168.9L276.6,172.8L278.7,172.3L285.7,177.6L288.7,176.4L294.7,180.6L298.9,179.9L299.3,183.7L306.5,184.5L308.6,186.7L309.8,184.1L317.4,186.4L317.1,184.7L322.0,183.4L324.2,185.7L329.5,186.5L329.9,191.6L335.0,193.0L335.9,194.9L338.6,194.6L338.9,196.5L345.6,194.6L349.2,199.8L352.0,198.1L356.9,198.9L363.3,202.3L368.7,199.5L369.0,201.9L373.0,203.6L381.8,201.2L383.7,203.4L386.6,196.9L385.8,192.6L383.4,190.3L386.7,178.7L385.5,176.5L393.8,173.1L397.0,174.8L397.8,177.6L395.8,182.6L398.2,187.3L395.5,189.9L397.6,190.5L397.6,193.3L398.3,192.5L401.7,195.7L405.7,194.7L413.4,197.5L421.3,194.1L427.1,196.3L442.7,195.7L445.9,193.7L448.5,195.0L449.6,193.0L448.2,187.9L449.6,187.4L447.9,184.1L442.1,184.0L440.6,181.5L441.9,179.2L446.4,180.0L451.5,177.0L454.9,178.7L459.3,175.5L458.5,172.5L462.4,171.6L470.5,163.7L475.1,163.6L483.8,159.0L485.5,157.4L484.4,155.2L489.7,152.7L492.6,155.0L499.9,156.7L512.5,151.2L516.5,154.5L514.7,157.2L517.0,155.9L521.8,162.4L518.2,166.4L519.7,167.7L519.6,165.7L523.1,164.5L526.5,169.0L529.7,168.9L533.5,171.6L532.7,174.0L534.0,174.9L533.6,177.2L531.7,176.8L525.9,181.9L529.9,190.8L525.6,189.2L525.8,187.9L523.0,185.9L515.3,187.6L502.6,197.5L498.1,199.0L496.7,201.9L498.6,208.4L495.9,211.4L496.5,213.8L494.0,217.1L489.8,220.1L488.9,223.2L491.5,224.7L491.1,228.0L486.0,235.8L482.2,246.8L475.7,244.1L471.7,245.2L468.9,242.8L470.7,249.6L469.8,259.1L468.4,261.3L465.7,260.7L465.4,269.6L466.9,274.1L466.1,275.7L464.3,275.3L463.7,278.9L462.9,278.2L462.1,279.7L458.8,276.0L458.5,278.5L457.3,279.1L452.1,249.0L448.4,250.3L447.0,248.8L447.2,253.2L443.8,256.3L445.0,259.8L441.5,262.5L438.2,256.5L438.3,260.3L437.2,259.7L436.8,255.2L434.2,250.9L437.6,242.3L441.0,242.9L442.3,240.1L443.8,241.7L443.6,239.9L446.1,241.8L446.4,238.4L450.3,236.9L452.4,231.5L451.3,228.6L455.6,229.0L454.4,226.4L448.6,223.7L422.7,224.4L413.0,221.8L412.7,212.8L413.8,210.6L410.5,205.5L408.9,210.2L405.3,209.5L402.1,207.2L401.0,202.8L398.1,202.6L400.4,205.5L394.3,205.1L395.5,203.6L390.0,198.8L388.9,201.3L391.4,201.7L392.0,203.4L386.4,207.1L385.3,212.8L387.9,212.9L392.2,218.1L396.6,217.9L397.1,220.6L399.7,221.7L399.7,222.3L398.4,224.1L390.7,223.3L390.0,227.9L388.9,229.1L385.8,228.0L386.4,229.3L383.7,232.6L388.9,237.6L395.4,239.4L395.9,244.5L392.8,246.6L392.5,250.2L396.4,252.9L395.1,257.0L399.5,257.7L397.1,261.3L399.1,264.1L398.6,269.0L401.2,276.0L399.4,280.5L401.2,285.0L398.3,285.1L397.4,282.6L397.2,285.3L395.2,284.3L396.1,278.5L393.8,277.4L392.5,281.9L391.9,279.6L390.9,280.5L390.8,285.4L390.5,285.5L390.6,285.2L390.3,284.7L390.6,283.9L390.4,283.6L389.9,285.8L390.0,283.5L388.0,283.3L387.5,286.3L386.1,279.5L386.9,276.1L386.5,275.4L383.9,274.9L386.6,276.9L380.5,284.0L369.1,286.7L366.2,290.1L364.8,293.6L367.2,299.1L365.5,299.9L368.7,300.8L363.3,304.0L362.9,306.2L364.2,306.7L362.4,308.2L364.4,307.3L359.9,310.1L358.3,313.2L356.6,313.5L357.5,314.1L344.2,318.5L336.2,323.8L321.6,342.4L312.4,347.3L307.0,354.9L292.4,364.4L291.5,366.2L291.5,367.2L293.3,368.1L292.9,365.2L293.5,366.6L293.3,368.2L293.0,369.6L291.8,370.1L293.5,369.8L292.5,372.0L291.7,370.4L292.4,372.6L282.9,377.0L280.4,375.9L275.8,377.3L270.5,387.3L268.8,387.5L268.4,385.0L266.4,384.2L259.7,388.0L256.3,398.3L258.6,406.9L257.5,415.7L261.1,429.2L258.0,443.4L253.5,450.7L251.6,457.1L253.6,480.6L249.7,479.6L244.2,481.4L243.8,485.2L237.9,494.8L238.8,497.3L242.5,498.4L237.3,498.9L227.7,502.9L224.6,514.0L216.3,519.2L212.5,518.3L207.7,514.4L200.2,504.9L202.1,503.3L200.1,504.3L197.2,496.9L195.8,485.4L195.3,486.4L190.1,472.4L189.4,466.5L184.1,456.4L178.7,451.3L172.7,436.9L170.6,428.2L171.0,423.1L166.3,412.1L167.7,412.7L166.2,411.9L164.0,404.6L161.3,403.5L162.1,402.0L158.0,398.1L157.8,393.9L156.0,392.5L157.6,392.2L155.2,389.4L156.1,388.3L155.2,389.0L150.7,381.4L149.3,375.8L150.9,375.2L149.4,375.5L148.5,373.5L150.5,373.7L148.5,372.0L149.9,371.7L148.3,369.7L148.7,365.6L147.8,365.3L147.5,364.2L148.0,365.1L148.6,364.4L146.5,359.9L147.6,360.6L148.2,360.0L146.2,358.2L145.7,355.4L146.9,354.9L145.6,354.5L143.9,348.7L144.9,347.9L142.4,344.0L142.9,343.0L145.1,345.3L144.8,342.3L143.9,343.2L142.2,341.8L141.9,338.5L143.5,339.7L141.1,335.8L142.5,333.5L143.4,334.3L143.1,334.8L143.4,335.3L143.7,335.4L143.3,332.8L142.0,332.3L144.5,330.2L143.5,330.4L143.2,327.2L142.8,329.9L140.3,332.4L140.0,325.2L142.0,325.5L139.3,322.6L141.7,321.5L139.1,321.4L137.9,316.1L141.8,304.1L141.0,300.4L141.5,300.6L142.3,300.1L140.6,299.5L141.0,296.5L139.6,297.2L139.2,296.0L141.0,295.4L138.7,294.5L140.0,292.9L137.7,294.6L137.6,292.4L138.0,292.1L138.5,292.6L139.3,292.6L137.0,290.8L139.6,288.2L137.8,288.3L138.3,287.3L142.3,284.3L136.0,284.5L137.3,280.3L137.9,279.6L138.9,279.8L139.3,279.5L139.4,279.2L137.8,279.3L136.0,280.5L135.6,279.1L136.8,275.2L139.6,275.7L142.0,274.1L136.0,273.4L134.3,275.2L132.6,273.4L132.2,276.9L130.3,278.3L131.4,280.0L131.1,279.7L130.8,279.5L130.0,279.4L132.3,285.2L128.8,290.5L129.2,292.5L118.5,298.3L108.6,301.3L97.9,295.0L78.4,273.4L80.5,270.4L80.0,272.0L82.5,271.5L83.0,274.3L87.1,273.0L87.6,271.4L90.1,273.1L91.1,270.5L92.3,271.8L95.2,269.3L98.2,269.3L102.6,262.0L100.0,262.4L98.9,260.5L99.0,262.3L93.6,262.9L90.8,266.0L86.6,265.3L85.2,263.5L82.5,264.3L80.6,262.3L80.4,262.9L79.6,261.7L79.2,262.2L79.1,261.6L78.8,262.0L75.5,260.1L73.5,258.5L74.9,259.3L72.7,257.5L74.3,256.2L70.6,253.2L70.9,251.9L70.2,252.6L72.1,249.1L76.4,246.3L71.6,248.6L70.2,247.3L69.0,251.4L66.1,250.8L69.0,248.8L66.4,248.9L69.1,244.6L75.4,244.7L76.3,238.8L77.2,240.5L78.5,238.9L79.4,240.3L88.9,239.1L91.1,241.2L95.8,241.2L97.2,239.1L104.4,236.9L104.5,239.8L106.8,240.4L113.3,237.2L111.4,236.5L111.2,233.9L113.0,232.3L109.6,224.3L106.0,220.1L106.0,214.8L99.7,214.6L97.0,210.7L98.2,200.1L92.6,199.5L87.6,196.8L88.8,189.2L101.4,174.9L104.8,174.9L107.2,179.6L109.4,180.2L125.8,175.8L133.7,161.8L142.6,157.4L148.0,148.0L149.8,141.5L159.0,137.1L157.5,134.4L158.4,132.1L160.6,131.5L166.1,124.3L170.6,122.0L167.6,121.0L168.3,117.0L169.9,115.9L167.2,110.9L169.2,107.9L173.5,105.1L179.3,104.5L181.4,102.1L177.1,97.8L170.4,97.5L170.7,91.5L169.7,93.0L165.4,92.7L158.3,88.2L153.6,87.1L153.0,73.4L149.8,65.0L150.7,61.7L153.9,61.8L155.1,58.3L160.2,56.1L161.6,52.2L155.4,50.4L154.5,48.2L156.0,45.2L149.9,45.1L148.7,42.8L145.4,41.8L146.3,39.4L136.5,39.5L136.2,32.9L142.9,28.7L144.4,24.9L157.2,24.4L154.2,21.0L160.1,22.5L166.2,19.6L168.5,20.2L170.5,18.0L172.9,18.6L173.9,20.7L177.8,19.1L182.1,20.4L182.8,24.4L187.2,23.9L191.9,29.4L203.0,34.2L204.9,39.4L213.1,41.8L215.9,45.8ZM484.5,426.6L484.4,427.0L484.1,426.9L484.3,426.4L484.5,426.6ZM477.4,533.6L477.4,534.0L478.0,534.2L478.0,536.2L478.3,536.4L478.5,537.3L479.1,537.7L478.9,537.8L478.7,537.5L478.5,537.8L479.0,538.4L478.5,538.7L478.5,539.3L478.2,539.4L478.2,540.4L478.5,540.6L478.3,541.0L478.0,541.3L477.6,540.9L477.1,542.0L476.8,541.8L476.9,540.9L476.5,540.6L476.6,540.3L476.3,539.8L476.5,539.7L476.0,539.1L475.9,539.3L475.3,537.8L474.9,537.4L474.4,537.4L474.2,535.9L474.5,535.7L474.2,535.5L474.6,535.0L474.7,534.5L475.4,534.5L475.9,534.0L476.6,534.2L476.7,533.6L477.4,533.6ZM477.6,446.7L477.6,447.0L477.2,447.0L477.3,446.6L477.6,446.7ZM475.5,530.8L476.0,531.1L476.1,531.4L475.5,532.4L474.9,532.6L474.3,533.5L473.9,532.4L474.1,532.2L474.0,531.3L475.2,531.0L475.2,530.1L475.5,530.8ZM473.6,510.6L474.0,512.5L473.7,512.6L473.7,513.3L473.6,510.6ZM473.0,518.2L473.5,519.6L473.4,519.8L473.0,519.3L473.1,519.1L472.8,518.4L473.0,518.2ZM472.9,520.2L473.2,521.0L473.1,521.7L471.9,520.6L472.4,520.1L472.6,520.5L472.6,520.0L472.9,520.2ZM472.6,516.7L472.4,517.3L472.1,517.4L471.8,517.9L472.6,518.9L472.6,519.8L472.3,519.7L472.0,519.9L472.0,520.5L471.8,520.5L471.6,519.7L472.0,519.8L472.0,519.3L472.1,519.6L472.4,519.3L472.1,519.0L471.6,519.6L471.5,519.0L471.7,518.9L471.3,518.5L471.1,517.4L471.9,516.4L472.6,516.7ZM470.1,520.4L470.1,521.0L470.5,521.1L471.0,521.7L471.1,522.5L471.0,522.7L470.5,522.2L469.7,522.6L469.2,522.4L469.2,521.8L469.4,521.6L468.7,521.7L468.6,521.2L468.9,520.5L469.6,520.1L470.1,520.4ZM467.7,516.7L467.3,516.4L467.4,516.0L467.6,515.9L467.7,516.7ZM466.0,514.5L465.8,515.7L467.0,516.7L466.9,517.1L465.6,516.5L465.1,515.8L465.4,514.5L466.0,514.5ZM465.5,446.9L465.4,447.9L465.2,447.5L464.8,447.5L464.9,447.1L465.1,446.9L465.2,447.3L465.5,446.9ZM465.1,448.1L465.2,449.6L464.9,450.0L464.4,449.0L464.8,447.7L465.1,448.1ZM464.3,424.2L464.5,425.8L464.1,426.2L464.3,426.7L463.9,426.7L464.3,426.8L464.5,427.2L464.8,427.0L464.7,427.3L464.9,427.2L464.6,427.6L465.2,428.5L464.8,428.8L464.7,428.5L464.4,428.6L464.5,428.1L463.8,428.1L463.6,428.5L463.2,427.9L463.1,428.2L463.7,428.8L463.6,429.1L463.9,428.7L464.0,429.4L464.5,429.4L464.5,429.7L464.8,429.6L464.3,430.9L464.3,433.1L463.9,433.7L463.3,433.6L463.4,433.9L463.2,434.0L462.7,433.5L462.8,432.5L462.7,433.3L462.0,432.6L462.4,433.1L461.8,433.4L462.4,433.4L462.3,434.2L462.8,434.7L462.3,435.1L462.1,434.3L461.9,435.2L461.5,435.2L461.5,435.7L461.8,435.8L461.7,436.2L460.6,435.9L460.4,434.6L460.6,434.3L460.9,434.4L461.0,434.0L460.4,433.9L460.6,433.6L460.4,432.6L460.6,432.9L460.8,432.9L460.7,432.5L460.9,432.5L461.0,432.2L460.7,432.0L461.0,431.8L461.2,432.0L461.4,431.8L460.7,431.5L460.8,431.2L461.1,431.2L460.9,431.0L461.0,430.1L461.4,430.1L461.4,429.8L460.9,429.5L461.2,429.0L460.9,428.8L461.2,427.7L461.4,427.9L461.8,427.5L461.5,427.5L461.3,427.2L461.8,427.2L461.7,426.9L461.9,426.7L461.7,426.1L462.2,425.9L462.2,425.6L462.7,425.6L462.3,425.4L462.7,425.1L462.5,425.1L462.5,424.9L463.3,424.8L463.6,425.0L463.6,424.4L464.0,424.8L464.3,424.2ZM464.6,512.9L464.7,512.5L464.9,512.5L465.0,513.0L464.6,512.9ZM464.0,454.0L464.8,454.1L465.0,454.3L464.5,454.7L464.0,454.3L464.0,454.0ZM463.2,450.6L463.8,450.9L464.4,452.4L464.6,453.2L464.4,453.5L463.7,452.5L463.8,452.3L464.2,452.6L463.8,452.3L464.0,452.1L463.8,451.8L463.9,452.1L463.8,452.3L463.7,452.0L463.6,451.9L463.7,452.3L463.5,452.4L463.1,451.7L462.5,451.5L463.2,450.6ZM464.1,449.0L464.6,450.1L464.5,450.6L463.9,450.0L463.8,449.1L464.2,448.6L464.1,449.0ZM464.1,422.6L464.3,423.4L463.5,422.9L464.1,422.6ZM463.9,434.2L463.5,435.4L463.0,435.3L463.4,435.1L463.1,434.8L463.2,434.4L463.4,434.7L463.6,434.3L463.9,434.2ZM463.7,449.5L463.8,450.3L463.6,450.6L463.2,450.2L463.2,449.6L463.7,449.5ZM463.4,448.9L463.7,449.2L463.4,449.5L463.0,448.9L463.4,448.9ZM462.2,435.4L462.5,435.7L462.3,436.2L462.6,436.1L463.1,437.4L462.7,438.0L463.0,438.1L463.5,439.2L463.3,439.3L463.1,440.6L462.9,440.7L462.8,440.8L463.1,440.8L463.5,442.2L463.3,443.0L463.1,443.1L463.0,442.9L462.6,443.4L463.2,443.3L462.5,443.8L462.4,444.4L462.0,443.8L462.2,443.6L462.2,443.5L461.9,443.8L461.3,443.3L462.2,444.2L461.9,444.3L460.6,443.9L460.7,443.6L460.6,443.5L460.6,443.9L461.1,444.1L461.5,445.1L462.0,445.4L462.1,445.6L461.7,445.7L462.0,445.9L461.0,446.2L460.1,445.9L460.0,446.3L459.6,446.3L458.9,445.7L459.1,442.9L458.9,442.4L459.1,441.1L458.7,440.8L459.2,440.8L459.2,440.3L459.4,440.6L459.8,439.9L460.2,439.9L460.3,440.5L460.4,439.3L460.1,439.8L459.5,439.8L459.7,438.9L459.3,437.2L459.5,437.1L459.6,437.4L459.8,436.9L460.3,437.2L460.5,436.1L461.4,436.0L461.6,436.3L462.1,435.9L462.2,435.4ZM463.2,444.2L462.9,444.9L462.7,445.3L462.5,445.1L462.7,444.3L463.0,444.3L463.1,443.9L463.2,444.2ZM462.9,433.9L462.9,434.2L462.5,434.1L462.5,433.7L462.9,433.9ZM462.8,446.1L462.6,447.4L462.5,446.8L462.2,446.8L462.3,446.4L462.7,446.6L462.8,446.1ZM462.7,448.1L462.6,447.6L462.8,447.6L462.7,448.1ZM462.2,447.1L462.4,447.7L462.0,447.4L461.8,447.8L461.7,447.4L462.2,447.1ZM462.0,444.4L461.9,445.0L461.3,444.5L461.4,444.3L462.0,444.4ZM460.1,446.1L461.7,446.2L462.0,446.5L462.0,447.0L461.6,447.3L461.9,448.1L461.3,448.0L461.5,448.6L460.8,448.6L461.0,448.8L460.6,449.2L460.8,449.6L460.3,449.7L460.6,449.9L460.0,450.4L459.6,449.8L460.2,447.3L460.0,447.5L459.6,447.1L459.8,446.8L460.0,447.0L460.2,446.6L460.1,446.1ZM460.1,498.8L460.7,499.5L460.9,500.8L460.5,501.2L459.5,501.1L459.2,500.7L459.2,499.6L459.9,499.5L460.1,498.8ZM459.1,447.6L459.0,448.6L459.5,448.3L459.9,448.4L459.5,449.7L459.6,450.4L459.5,450.4L459.3,450.6L459.0,450.5L459.4,450.6L459.6,450.5L459.6,450.3L460.0,450.6L460.4,450.5L460.0,451.0L459.8,450.8L459.5,450.9L460.0,451.4L459.7,451.5L459.8,451.8L459.4,451.8L459.5,452.0L459.2,452.1L459.4,452.3L459.2,452.7L459.4,452.6L459.5,453.2L459.7,452.6L460.3,452.5L460.5,453.2L459.9,456.6L459.7,456.5L459.6,456.9L459.0,456.6L458.8,456.7L459.1,456.7L459.1,457.2L458.4,457.5L458.5,457.9L458.7,457.7L458.9,458.0L458.9,457.5L459.2,457.6L459.5,457.4L459.3,457.0L459.9,457.3L459.9,457.6L459.5,457.7L459.8,457.7L459.8,458.2L459.2,460.5L459.0,460.0L458.1,459.8L458.1,458.9L457.9,458.7L457.7,459.0L457.5,458.1L457.9,458.1L458.0,457.8L457.5,457.7L457.2,457.1L457.4,456.4L456.9,456.4L456.8,456.7L456.4,454.6L456.6,454.3L456.6,454.1L456.2,454.5L456.0,454.1L456.3,453.0L456.8,452.4L457.1,452.8L457.1,453.4L457.3,453.1L457.4,453.2L457.5,454.0L457.7,449.6L458.3,447.8L458.5,448.4L458.5,447.8L458.6,447.6L458.8,447.7L458.9,447.3L459.1,447.6ZM460.0,452.3L459.7,452.4L459.6,452.2L459.9,452.0L460.0,452.3ZM459.5,447.9L459.6,447.3L460.0,447.6L460.0,448.3L459.3,448.1L459.5,447.2L459.5,447.9ZM459.3,436.5L459.3,437.0L459.1,437.0L459.3,436.5ZM459.1,437.1L459.4,438.4L459.4,439.0L458.9,437.7L459.1,437.1ZM459.4,446.3L459.3,447.4L459.2,447.5L459.1,446.3L459.4,446.3ZM459.3,434.6L459.3,436.4L458.6,437.2L458.8,437.5L458.5,437.9L458.2,436.6L458.5,436.2L458.6,435.2L458.4,434.9L458.8,434.3L459.3,434.6ZM459.4,432.5L459.1,433.1L458.8,432.4L459.4,432.5ZM459.4,463.2L459.0,463.4L459.4,463.0L459.4,463.2ZM458.8,464.6L458.9,463.9L459.1,463.7L459.1,464.2L458.8,464.6ZM458.4,460.2L458.8,461.4L458.1,461.7L458.8,462.0L458.8,462.4L457.4,462.8L457.1,462.4L457.2,461.8L457.7,461.8L457.6,460.2L458.0,459.8L458.4,460.2ZM457.7,459.1L457.7,459.5L457.5,459.6L457.4,459.2L457.7,459.1ZM457.6,458.9L457.4,458.9L457.4,458.6L457.5,458.6L457.6,458.9ZM456.4,471.0L456.5,470.7L457.1,471.2L457.2,472.3L456.7,472.2L457.6,472.8L457.6,474.4L456.4,475.7L456.9,476.1L456.0,477.2L455.4,477.1L454.6,476.5L453.8,476.8L454.3,475.1L453.8,474.6L453.8,472.3L454.0,472.1L454.2,472.3L455.7,470.6L455.9,471.0L455.9,470.5L456.3,470.5L456.4,471.0ZM457.3,459.6L457.1,459.2L457.2,458.8L457.3,459.6ZM456.3,458.3L456.9,458.6L456.7,459.0L456.3,459.2L456.3,458.3ZM456.7,459.4L456.7,459.8L456.5,459.5L456.7,459.4ZM451.0,458.6L452.1,458.7L452.2,459.5L452.0,459.8L451.2,459.4L451.0,458.6ZM397.0,285.5L397.9,286.0L397.9,286.3L397.0,286.2L397.0,285.5ZM395.9,284.7L396.3,285.9L395.7,286.0L395.6,285.7L395.3,286.0L395.1,285.9L395.1,284.9L394.6,284.2L394.8,283.7L394.9,284.2L395.4,284.6L395.9,284.7ZM394.1,278.4L395.0,278.7L394.6,279.1L394.7,279.3L394.5,279.7L393.7,279.5L393.8,278.6L394.1,278.4ZM394.3,280.2L393.9,280.9L394.1,281.0L393.9,282.4L393.7,282.4L393.4,281.9L393.5,281.6L393.1,281.2L393.5,280.5L393.7,280.7L393.8,280.1L394.3,280.2ZM393.1,281.3L393.5,281.7L393.4,282.2L393.1,282.2L392.9,281.5L393.1,281.3ZM392.7,283.3L393.3,284.2L393.0,284.6L393.1,285.3L392.1,284.6L391.9,283.7L392.3,283.3L392.7,283.3ZM392.0,284.7L393.0,285.6L392.7,286.1L392.3,286.2L391.8,285.6L392.0,284.7ZM392.6,282.1L392.7,283.3L392.2,283.2L391.9,283.5L391.7,282.5L392.3,282.0L392.6,282.1ZM391.9,286.5L391.3,286.3L391.5,285.6L392.1,286.0L391.9,286.5ZM388.9,283.8L389.3,284.7L388.6,285.5L388.7,284.4L388.4,283.8L388.9,283.8ZM387.2,284.4L387.0,285.7L386.5,284.1L386.8,283.5L387.1,283.9L386.8,284.3L387.2,284.4ZM386.8,286.1L386.4,286.1L386.4,285.6L386.8,286.1ZM386.4,282.0L386.1,284.2L385.6,284.2L386.1,284.3L385.9,285.1L385.4,285.2L384.3,284.8L384.6,283.3L385.8,280.9L386.4,282.0ZM384.4,280.2L384.9,278.5L385.9,278.3L384.8,279.9L384.4,280.2ZM154.0,471.8L154.7,471.9L154.0,472.0L154.0,471.8ZM154.0,483.7L154.0,483.3L154.1,483.5L154.0,483.7ZM153.8,484.9L153.6,484.7L153.9,484.3L153.8,484.9ZM144.0,515.9L143.8,515.8L143.7,515.7L144.2,515.7L144.5,515.4L144.6,515.0L144.7,514.9L144.5,515.6L144.0,515.9ZM143.4,460.1L143.6,460.5L143.6,460.6L143.4,460.1ZM139.8,465.4L140.2,464.3L140.5,464.1L139.8,465.4ZM138.9,466.5L139.2,466.3L138.9,466.7L138.9,466.5ZM138.5,456.9L138.5,456.7L138.6,456.5L138.5,456.9ZM136.8,476.6L137.2,475.9L137.3,476.0L137.3,476.2L136.8,476.6ZM135.9,472.5L135.8,472.4L135.9,472.4L135.9,472.5ZM132.0,469.6L132.1,469.8L132.0,469.8L132.0,469.6ZM131.8,485.2L132.0,485.2L131.9,485.4L131.8,485.2ZM130.6,470.7L130.5,471.2L130.3,471.4L130.2,470.9L130.6,470.7ZM130.4,458.5L130.5,458.2L130.6,458.4L130.4,458.5ZM68.4,245.2L68.6,245.3L68.4,245.3L68.4,245.2ZM66.1,248.1L66.5,247.8L66.0,248.8L66.0,248.6L66.1,248.1Z"/>
                        <g id="hvMapLines"></g><g id="hvMapPulses"></g>
                        <?php foreach ($hv_markets as $m) :
                            $left = in_array($m['c'], ['Bengaluru', 'Ahmedabad'], true); ?>
                        <g class="hv-mnode<?= $m['t'] === 'edge' ? ' edge' : ''; ?><?= $m['t'] === 'up' ? ' up' : ''; ?><?= $m['c'] === 'Mumbai' ? ' sel' : ''; ?>" tabindex="0" role="button" aria-label="<?= esc_attr($m['c']); ?>" data-c="<?= esc_attr($m['c']); ?>" transform="translate(<?= (float) $m['x']; ?>,<?= (float) $m['y']; ?>)">
                            <?php if ($m['t'] === 'dc') : ?><circle class="pulse" r="6"/><?php endif; ?>
                            <circle class="core" r="<?= $m['t'] === 'dc' ? 7 : 5; ?>"/>
                            <text x="<?= $left ? -12 : 12; ?>" y="4" text-anchor="<?= $left ? 'end' : 'start'; ?>"><?= esc_html($m['c']); ?></text>
                        </g>
                        <?php endforeach; ?>
                    </svg>
                    <div class="hv-mapleg font-secondary"><span><i style="width:1.2rem;height:1.2rem;background:var(--color-light-green)"></i>Datacenter</span><span><i style="width:0.9rem;height:0.9rem;background:var(--color-light-green)"></i>Edge</span><span><i style="width:1rem;height:1rem;border:1.5px solid var(--color-light-green)"></i>Upcoming</span></div>
                </div>

                <div class="hv-citypanels" aria-live="polite">
                    <?php
                    /* Invisible sizer: built from the longest content of all cities (most rows, longest texts), so every
                       city panel gets the same fixed height (the global CSS forces [hidden] to display:none, so the
                       hidden panels themselves cannot hold the space). Not focusable, hidden from screen readers. */
                    $hv_sz_rows = 0; $hv_sz_lbl = ''; $hv_sz_val = ''; $hv_sz_city = ''; $hv_sz_cta = '';
                    foreach ($hv_markets as $m) {
                        $hv_sz_rows = max($hv_sz_rows, count($m['rows']));
                        if (strlen($m['c']) > strlen($hv_sz_city)) { $hv_sz_city = $m['c']; }
                        $cta = 'Explore ' . ($m['t'] === 'dc' ? $m['c'] . ' datacenters' : 'edge datacenters');
                        if (strlen($cta) > strlen($hv_sz_cta)) { $hv_sz_cta = $cta; }
                        foreach ($m['rows'] as $row) {
                            if (strlen($row[0]) > strlen($hv_sz_lbl)) { $hv_sz_lbl = $row[0]; }
                            if (strlen($row[1]) > strlen($hv_sz_val)) { $hv_sz_val = $row[1]; }
                        }
                    }
                    ?>
                    <div class="hv-card hv-cityp-sizer" aria-hidden="true" inert>
                        <div class="hv-cimg"></div>
                        <p class="hv-eyebrow font-secondary-bold text-sm">Upcoming edge datacenter</p>
                        <h3 class="font-primary font-bold text-lg xl:text-xl text-black"><?= esc_html($hv_sz_city); ?></h3>
                        <div class="hv-rows"><table class="font-secondary text-sm xl:text-md text-black">
                            <?php for ($r = 0; $r < $hv_sz_rows; $r++) : ?><tr><td><?= esc_html($hv_sz_lbl); ?></td><td class="font-secondary-bold"><?= esc_html($hv_sz_val); ?></td></tr><?php endfor; ?>
                        </table></div>
                        <div class="hv-citycta"><?= $hv_btn('#', $hv_sz_cta); ?></div>
                        <p class="text-[1.2rem] text-[var(--color-gray-2)]">Capacities as listed on ctrls.com.</p>
                    </div>
                    <?php foreach ($hv_markets as $m) :
                        $is_dc = $m['t'] === 'dc';
                        $img   = $m['img'] ?? 'files/Edge-DC.jpg';
                        $url   = $m['url'] ?? '/edge-data-centers-india/';
                        $type  = $is_dc ? 'Datacenter market' : ($m['t'] === 'edge' ? 'Edge datacenter' : 'Upcoming edge datacenter'); ?>
                    <div class="hv-card hv-cityp" data-city="<?= esc_attr($m['c']); ?>"<?= $m['c'] === 'Mumbai' ? '' : ' hidden'; ?>>
                        <div class="hv-cimg"><img src="<?= $assets_url ?>/<?= esc_attr($img); ?>" alt="CtrlS <?= esc_attr($m['c']); ?> datacenter"<?= !empty($m['pos']) ? ' style="object-position:' . esc_attr($m['pos']) . '"' : ''; ?> loading="lazy" onerror="this.classList.add('broken')"></div>
                        <p class="hv-eyebrow font-secondary-bold text-sm"><?= esc_html($type); ?></p>
                        <h3 class="font-primary font-bold text-lg xl:text-xl text-black"><?= esc_html($m['c']); ?></h3>
                        <div class="hv-rows"><table class="font-secondary text-sm xl:text-md text-black">
                            <?php foreach ($m['rows'] as $row) : ?><tr><td><?= esc_html($row[0]); ?></td><td class="font-secondary-bold"><?= esc_html($row[1]); ?></td></tr><?php endforeach; ?>
                        </table></div>
                        <div class="hv-citycta"><?= $hv_btn($url, 'Explore ' . ($is_dc ? $m['c'] . ' datacenters' : 'edge datacenters')); ?></div>
                        <p class="text-[1.2rem] text-[var(--color-gray-2)]">Capacities as listed on ctrls.com.</p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div id="hvFlag" class="hv-fcar mt-[3rem] fadeInUp" data-delay="0.2" role="region" aria-roledescription="carousel" aria-label="AI flagship campuses">
                <div class="hv-card hv-fview">
                    <div class="hv-ftrack">
                        <?php $hv_fn = count($hv_flagships); foreach ($hv_flagships as $i => $fl) : ?>
                        <a class="hv-fslide" href="<?= esc_url($fl['url']); ?>" role="group" aria-roledescription="slide" aria-label="<?= ($i + 1) . ' of ' . $hv_fn . ': ' . esc_attr($fl['h']); ?>"<?= $i ? ' tabindex="-1" aria-hidden="true"' : ''; ?>>
                            <div class="hv-fimg"><img src="<?= $assets_url ?>/<?= esc_attr($fl['img']); ?>" alt="<?= esc_attr($fl['h']); ?>" loading="lazy" onerror="this.classList.add('broken')"></div>
                            <div class="hv-ftext">
                                <p class="hv-who font-secondary-bold"><?= esc_html($fl['who']); ?></p>
                                <h3 class="font-primary font-bold text-lg xl:text-xl text-black mt-[1rem]"><?= esc_html($fl['h']); ?></h3>
                                <p class="font-secondary text-sm xl:text-md text-[var(--color-gray-2)] mt-[1.4rem]"><?= esc_html($fl['p']); ?></p>
                                <span class="hv-link font-secondary-bold text-sm mt-[2rem]"><?= esc_html($fl['cta']); ?> <?= $hv_half; ?></span>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="hv-fctl">
                    <div class="hv-fdots">
                        <?php for ($i = 0; $i < $hv_fn; $i++) : ?><button type="button" aria-label="Show campus <?= $i + 1; ?>"<?= $i ? '' : ' aria-current="true"'; ?>><i></i></button><?php endfor; ?>
                    </div>
                    <div class="hv-farrows">
                        <button type="button" class="hv-fprev" aria-label="Previous campus"><svg viewBox="0 0 32.6 13.1" aria-hidden="true" style="transform:scaleX(-1)"><path d="M32.6 13.1H0v-2h28.4l-7.7-9.9L22.3 0l10.3 13.1Z"/></svg></button>
                        <button type="button" class="hv-fnext" aria-label="Next campus"><svg viewBox="0 0 32.6 13.1" aria-hidden="true"><path d="M32.6 13.1H0v-2h28.4l-7.7-9.9L22.3 0l10.3 13.1Z"/></svg></button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 06 · SEVEN THINGS + LAB -->
    <section id="seven" class="hv bg-[var(--color-grey-1)] py-[5rem] xl:py-[12rem]">
        <div class="offset [--offsetspan:1] col [--colspan:18] xl:[--colspan:10] px-[2rem] xl:px-[3rem]">
            <?php $hv_head('The evaluation guide', "Seven things a datacenter must get right. Here's how we do each."); ?>

            <div id="hvSevTabs" class="hv-chips mt-[4rem] xl:mt-[4.8rem]" role="tablist" aria-label="Seven things">
                <?php foreach ($hv_seven as $i => $s) : ?>
                <button type="button" class="hv-chip font-secondary-bold text-sm" role="tab" id="hv-st-<?= $i; ?>" aria-controls="hv-sp-<?= $i; ?>" data-k="<?= esc_attr($s['k']); ?>" aria-selected="<?= $i === 0 ? 'true' : 'false'; ?>" tabindex="<?= $i === 0 ? '0' : '-1'; ?>"><?= esc_html($s['k']); ?></button>
                <?php endforeach; ?>
            </div>
            <div class="mt-[3rem]">
                <?php foreach ($hv_seven as $i => $s) : ?>
                <div class="hv-card hv-sevcopy" role="tabpanel" id="hv-sp-<?= $i; ?>" aria-labelledby="hv-st-<?= $i; ?>"<?= $i === 0 ? '' : ' hidden'; ?>>
                    <p class="hv-eyebrow font-secondary-bold text-sm mb-[1rem]"><?= sprintf('%02d', $i + 1); ?> · <?= esc_html($s['k']); ?></p>
                    <h3 class="font-primary font-bold text-lg xl:text-xl text-black"><?= esc_html($s['h']); ?></h3>
                    <ul class="hv-sq font-secondary text-sm xl:text-md text-black mt-[2rem]">
                        <?php foreach ($s['pts'] as $pt) : ?><li><span><?= wp_kses($pt, ['a' => ['class' => [], 'href' => []], 'span' => ['class' => []], 'svg' => ['class' => [], 'viewbox' => [], 'aria-hidden' => []], 'path' => ['d' => []]]); ?></span></li><?php endforeach; ?>
                    </ul>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="hv-cdiff">
                <p class="hv-eyebrow font-secondary-bold text-sm mt-[5rem] xl:mt-[5.6rem] mb-[1.8rem]">Check the difference</p>
                <div class="hv-ctabs" role="tablist" aria-label="Check the difference">
                    <button type="button" role="tab" id="hvCtAI" aria-controls="hvPAI" aria-selected="true" class="hv-ctab on font-secondary-bold text-sm xl:text-md">AI-ready</button>
                    <button type="button" role="tab" id="hvCtR4" aria-controls="hvPR4" aria-selected="false" tabindex="-1" class="hv-ctab font-secondary-bold text-sm xl:text-md">Rated-4</button>
                </div>

                <!-- AI-ready: will your workload fit? -->
                <div id="hvPAI" role="tabpanel" aria-labelledby="hvCtAI" class="hv-dark hv-aibox">
                    <p class="hv-who font-secondary-bold">Check the difference with AI-ready</p>
                    <h3 class="font-primary font-bold text-lg xl:text-xl text-white mt-[0.6rem]">Will your AI workload fit?</h3>
                    <p class="font-secondary text-sm xl:text-md text-[#d2d9d9] mt-[0.6rem] xl:max-w-[80rem]">AI runs on GPU servers that need far more power and cooling than everyday IT. Pick a workload, or drag the slider, to see what it needs and who can host it.</p>
                    <div class="hv-ai-chips" role="group" aria-label="Workloads" id="hvAiChips"></div>
                    <div class="hv-ai-slider">
                        <div class="hv-ai-shead"><label for="hvAiKw" class="font-secondary-bold">Power per server rack: drag to compare</label><span class="hv-ai-lk font-secondary"><i></i>Air cooling limit, about 35 kW</span></div>
                        <div class="hv-ai-trk"><div class="hv-ai-track" id="hvAiTrack"></div><div class="hv-ai-fill" id="hvAiFill"></div><div class="hv-ai-mark" id="hvAiMark"></div><input id="hvAiKw" type="range" min="5" max="250" step="1" value="10"></div>
                        <div class="hv-ai-scale font-secondary"><span>5 kW</span><span>50</span><span>100</span><span>150</span><span>200</span><span>250 kW</span></div>
                    </div>
                    <div class="hv-ai-grid">
                        <div class="hv-ai-rackwrap">
                            <div class="hv-ai-kw font-primary font-bold"><span id="hvAiKwv">10</span><small>kW</small></div>
                            <p class="hv-ai-kwl font-secondary">per server rack</p>
                            <div class="hv-ai-rack" id="hvAiRack" aria-hidden="true"></div>
                            <div><p class="hv-ai-wl font-secondary-bold" id="hvAiWl"></p><p class="hv-ai-wd font-secondary" id="hvAiWd"></p></div>
                        </div>
                        <div class="hv-ai-right">
                            <div class="hv-ai-cool" aria-live="polite"><svg viewBox="0 0 64 64" id="hvAiCico" aria-hidden="true"></svg><div><h4 class="font-secondary-bold" id="hvAiCh"></h4><p class="font-secondary" id="hvAiCp"></p></div></div>
                            <div class="hv-ai-cmp" aria-live="polite">
                                <div class="hv-ai-res" id="hvAiRT"><p class="hv-who font-secondary-bold">Typical datacenter</p><p class="v font-primary font-bold" id="hvAiVT"></p><p class="font-secondary" id="hvAiPT"></p></div>
                                <div class="hv-ai-res ok" id="hvAiRC"><p class="hv-who font-secondary-bold">CtrlS AI-ready halls</p><p class="v font-primary font-bold" id="hvAiVC"></p><p class="font-secondary" id="hvAiPC"></p></div>
                            </div>
                            <p class="hv-ai-src font-secondary">Industry ranges from CtrlS articles: <a href="/blogs/7-questions-choosing-ai-ready-datacenter/">7 Questions to Ask Before Choosing an AI-Ready Datacenter</a> and <a href="/blogs/ai-factories-vs-traditional-datacenters-architecture/">AI Factories vs. Traditional Datacenters</a>.</p>
                        </div>
                    </div>
                </div>

                <!-- Rated-4: power failure simulator -->
                <div id="hvPR4" role="tabpanel" aria-labelledby="hvCtR4" class="hv-dark hv-lab" hidden aria-label="Power failure simulator">
                    <div class="hv-labhead">
                        <div class="xl:max-w-[67rem]">
                            <p class="hv-who font-secondary-bold">Check the difference with Rated-4</p>
                            <h3 class="font-primary font-bold text-lg xl:text-xl text-white mt-[0.6rem]">What happens when the power fails?</h3>
                            <p class="font-secondary text-sm xl:text-md text-[#d2d9d9] mt-[0.6rem]">Rated-4 is the highest datacenter design rating: every critical power system has a full, independent backup running alongside it. A typical Tier III datacenter has backups for some parts only.</p>
                        </div>
                        <div class="hv-labside">
                            <p class="hv-instr font-secondary text-sm text-[#d2d9d9]">Press "Simulate a power failure" to watch three things go wrong, one after another.</p>
                            <div class="flex flex-wrap gap-[1rem]">
                                <button type="button" id="hvDrill" class="group bg-light-green hover:bg-dark-green text-white inline-flex items-center cursor-pointer gap-1 px-[1rem] desktop:px-[1.5rem] pt-[1.2rem] pb-[0.8rem] desktop:pt-[1.6rem] desktop:pb-[1rem] transition-colors duration-300"><span class="text-white block text-[1.2rem] leading-[1.2rem] ipad-portrait:text-lg md:text-sm xl:text-lg font-secondary-bold desktop:text-[1.4rem] desktop:leading-[1.8rem] shrink-0">▶ Simulate a power failure</span></button>
                                <button type="button" id="hvReset" class="group border border-white hover:border-[var(--color-light-green)] text-white inline-flex items-center cursor-pointer gap-1 px-[1rem] desktop:px-[1.5rem] pt-[1.2rem] pb-[0.8rem] desktop:pt-[1.6rem] desktop:pb-[1rem] transition-colors duration-300"><span class="text-white block text-[1.2rem] leading-[1.2rem] ipad-portrait:text-lg md:text-sm xl:text-lg font-secondary-bold desktop:text-[1.4rem] desktop:leading-[1.8rem] group-hover:text-[var(--color-light-green)] transition-colors duration-300 shrink-0">Reset</span></button>
                            </div>
                        </div>
                    </div>
                    <div class="hv-sides"><div class="hv-side" id="hvSideA"></div><div class="hv-side" id="hvSideB"></div></div>
                    <p class="hv-caption font-secondary" id="hvCap" aria-live="polite"></p>
                </div>
            </div>

            <div class="flex flex-wrap gap-[1.4rem] mt-[3.4rem]">
                <?= $hv_btn($assets_url . '/whitepapers/the-ai-ready-datacenter-playbook.pdf', 'Download the AI-Ready Datacenter Playbook', 'primary', true); ?>
                <?= $hv_btn('/data-centers-in-india/', 'Book a campus visit', 'outline'); ?>
            </div>
        </div>
    </section>

    <!-- IMPACT / SUSTAINABILITY (kept from the previous homepage) -->
    <section id="sustainability" class="py-[5rem] xl:py-[12rem] stripe-bg">
        <div class="offset [--offsetspan:1] col [--colspan:18] xl:[--colspan:10] flex flex-col-reverse xl:flex-row items-end justify-between gap-[0rem] md:gap-[4rem] lg:gap-[0rem] xl:gap-[0rem]">
            <h4 class="col [--colspan:18] xl:[--colspan:4] font-primary font-bold text-4xl xl:text-6xl text-black border border-[var(--color-grey-2)] px-[2rem] py-[2rem] xl:px-[3rem] xl:py-[3rem] fadeInUp">Impact</h4>

            <lottie-player src="<?= $assets_url ?>/lottie/animated-block-01.json" background="transparent" speed="1" loop="true" autoplay="true" class="col [--colspan:18] md:[--colspan:9] xl:[--colspan:5] pl-[9rem]"></lottie-player>
        </div>
        <div class="offset [--offsetspan:1] col [--colspan:18] xl:[--colspan:6] px-[2rem] xl:px-[3rem] flex flex-col items-start gap-[2rem] xl:gap-[3rem] mt-[4rem] xl:mt-[12rem]">
            <h6 class="text-xl xl:text-5xl font-primary font-bold xl:max-w-[60rem] fadeInUp" data-delay="0.2">Sustainability Isn’t a Goal. It’s Our Blueprint.</h6>

            
            <a href="/about/esg-sustaiblity-initiatives/" class="group bg-light-green hover:bg-dark-green text-white inline-flex items-center cursor-pointer gap-1 px-[1rem] desktop:px-[1.5rem] pt-[1.2rem] pb-[0.8rem] desktop:pt-[1.6rem] desktop:pb-[1rem] transition-colors duration-300 desktop:text-lg  fadeInUp" data-delay="0.4"><span class="text-white block text-[1.2rem] leading-[1.2rem] ipad-portrait:text-lg md:text-sm xl:text-lg font-secondary-bold desktop:text-[1.4rem] desktop:leading-[1.8rem] group-hover:text-white shrink-0">GO GREEN WITH US</span><svg class="fill-white group-hover:fill-white group-hover:animate-horizontalwobble w-[2.5rem] h-[0.8rem] desktop:w-[3.05rem] desktop:h-[1.15rem] shrink-0 mt-[-0.4rem]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32.6 13.1"><path d="M32.6 13.1H0v-2h28.4l-7.7-9.9L22.3 0l10.3 13.1Z"></path></svg>
    </a>
        </div>

        <ul class="time-line-years offset [--offsetspan:1] col [--colspan:18] xl:[--colspan:10] items-center justify-between flex xl:gap-[3rem] [&>li]:font-secondary-bold [&>li]:text-[var(--color-grey-3)] [&>li]:text-lg xl:px-[3rem] mt-[4rem] border-b-[0.11rem] border-[var(--color-black)] [&>li]:border-l [&>li]:border-[#111] [&>li]:text-[0px] [&>li]:leading-[2rem] xl:[&>li]:border-none xl:[&>li]:text-lg xl:[&>li]:leading-normal [&>li]:relative [&>li:nth-child(5)]:border-none [&>li:nth-child(15)]:border-none">
            <li>2026</li>
            <li>2027</li>
            <li>2028</li>
            <li>2029</li>
            <li class="relative before:content-[''] before:w-full before:h-[0.7rem] before:bg-[var(--color-light-green)] before:absolute before:top-full before:left-0 after:content-[''] after:w-[0.01rem] xl:after:w-[0.11rem] after:h-[4.4rem] xl:after:h-[3.2rem] after:bg-[var(--color-black)] after:absolute after:bottom-[-1.3rem] xl:after:bottom-[-3.9rem] after:left-1/2 after:-translate-x-1/2">
                2030
                <span class="block absolute bottom-[-15.8rem] xl:bottom-[-20rem] left-0 w-[15rem] xl:w-[29.5729431rem] left-[50%] translate-x-[-50%] transform before:content-[''] before:w-[1.2rem] before:h-[1.2rem] before:bg-[var(--color-light-green)] before:absolute before:left-0 before:right-0 before:mx-auto before:top-[-1.3rem]">
                    <p class="font-primary font-bold text-2xl xl:text-5xl text-black text-center">2030</p>
                    <p class="font-secondary text-sm xl:text-lg text-black text-center">GW-scale planned renewable capacity</p>
                </span>
            </li>
            <li>2031</li>
            <li>2032</li>
            <li>2033</li>
            <li>2034</li>
            <li>2035</li>
            <li>2036</li>
            <li>2037</li>
            <li>2038</li>
            <li>2039</li>
            <li class="relative before:content-[''] before:w-full before:h-[0.7rem] before:bg-[var(--color-light-green)] before:absolute before:top-full before:left-0 after:content-[''] after:w-[0.01rem] xl:after:w-[0.11rem] after:h-[4.4rem] xl:after:h-[3.2rem] after:bg-[var(--color-black)] after:absolute after:top-[-1.3rem] xl:after:top-[-3.9rem] after:left-1/2 after:-translate-x-1/2">
                2040
                <span class="block absolute bottom-[-15.8rem] xl:bottom-auto xl:top-[-20rem] left-0 w-[13rem] xl:w-[29.5729431rem] left-[50%] translate-x-[-50%] transform before:content-[''] before:w-[1.2rem] before:h-[1.2rem] before:bg-[var(--color-light-green)] before:absolute before:left-0 before:right-0 before:mx-auto before:top-[-1.3rem] xl:before:top-auto xl:before:bottom-[-1.3rem]">
                    <p class="font-primary font-bold text-2xl xl:text-5xl text-black text-center">2040</p>
                    <p class="font-secondary text-sm xl:text-lg text-black text-center">Accelerating Towards Net Zero Excellence</p>
                </span>
            </li>
            <li>2041</li>
            <li>2042</li>
            <li>2043</li>
            <li>2044</li>
        </ul>

        <div class="w-screen max-w-full flex relative mt-[14rem]">
            <div class="image-parallax w-screen max-w-screen relative flex-none basis-[100vw] h-[50rem] overflow-hidden">
            <img src="<?= $assets_url ?>/images/home/impact-back-silhoutte.png" class="silhoutte absolute left-0 top-0 h-full max-w-max" alt="silhouette">
            <img src="<?= $assets_url ?>/images/home/impact-back.png" class="back absolute left-0 top-0 h-full max-w-max" alt="back">
            <img src="<?= $assets_url ?>/images/home/impact-middle.png" class="middle absolute left-0 top-0 h-full max-w-max" alt="middle">
            <img src="<?= $assets_url ?>/images/home/impact-front.png" class="front absolute left-0 top-0 h-full max-w-max" alt="front">
            </div>
        </div>
    </section>

<?php
$hv_cases = [
    ['who' => 'KFintech', 'h' => 'High-volume financial operations', 'n' => '2 Rated-4 DCs',
     'p' => 'A dual-datacenter strategy across Hyderabad and Mumbai, on a 99.995% uptime architecture.',
     'more' => 'Dedicated cage setups plus managed services from OS and storage to SOC operations.',
     'url' => '/case-studies/kfintech-powers-high-volume-financial-operations-with-ctrls-2/'],
    ['who' => 'Trigyn', 'h' => 'Global operations from Hyderabad DC1', 'n' => '2N+1',
     'p' => 'Power redundancy with zero single points of failure, for operations across 27 countries.',
     'more' => 'ILL, P2P, MPLS and multi-operator networks, with 24×7 NOC and SOC monitoring.',
     'url' => '/case-studies/trigyn-strengthens-global-operations-with-ctrls-high-resilience-infrastructure/'],
    ['who' => 'Public sector bank', 'h' => 'Disaster recovery at national scale', 'n' => '500 racks',
     'p' => 'A dedicated DR environment for a bank serving over 500 million customers.',
     'more' => 'Nine-zone physical security and 24×7 managed DR operations.',
     'url' => '/case-studies/public-sector-bank-strengthens-disaster-recovery-with-ctrls-2/'],
];

/* Certifications & awards carousel: image paths are relative to $assets_url (same as the rest of the theme). */
$hv_awards = [
    ['files/british-safety-council.jpg', 'British Safety Council – International Safety Award'],
    ['images/home/rated4-badge.jpg',     'ANSI/TIA-942 Rated-4, LEED Platinum'],
    ['files/w-media-awards.jpg',         'W.Media – Sustainable Transformation Strategy Award'],
    ['images/career/img4.jpg',           'Golden Peacock Award'],
];

/* Resources card image: the post's featured image, else its Yoast social (og) image.
 * Always served from the assets path ($assets_url/files/...), never from another domain; '' = brand placeholder. */
$hv_res_img = static function ($id) use ($assets_url) {
    $uploads = wp_get_upload_dir();
    $base    = untrailingslashit($uploads['baseurl']);
    $url     = get_the_post_thumbnail_url($id, 'medium_large');
    if (!$url) { $url = (string) get_post_meta($id, '_yoast_wpseo_opengraph-image', true); }
    if (!$url) { return ''; }
    $url = set_url_scheme($url);
    if (strpos($url, set_url_scheme($base)) !== 0) { return ''; } /* not a file from this site's uploads */
    return untrailingslashit($assets_url) . '/files' . substr($url, strlen(set_url_scheme($base)));
};

/* Resources: the latest 3 published posts in each category, newest first. */
$hv_latest = static function ($slugs, $label, $cta, $with_text = false) use ($hv_res_img) {
    $ids = get_posts([
        'post_type'           => 'post',
        'numberposts'         => 3,
        'post_status'         => 'publish',
        'orderby'             => 'date',
        'order'               => 'DESC',
        'category_name'       => implode(',', (array) $slugs),
        'ignore_sticky_posts' => true,
        'suppress_filters'    => false,
        'fields'              => 'ids',
    ]);
    return array_map(static function ($id) use ($label, $cta, $with_text, $hv_res_img) {
        return [
            'k'   => $label,
            'h'   => get_the_title($id),
            'url' => wp_make_link_relative(get_permalink($id)),
            'img' => $hv_res_img($id),
            'd'   => $with_text ? wp_trim_words(wp_strip_all_tags(get_the_excerpt($id)), 18, '…') : '',
            'cta' => $cta,
        ];
    }, $ids);
};
$hv_resources = [];
$hv_resources['Blogs']          = $hv_latest('blogs', 'Blog', 'Read');
/* Whitepapers: added manually (there are no whitepaper posts). PDFs and book mockup images are on the assets server (CDN). */
$hv_resources['Whitepapers']    = [
    ['k' => 'Whitepaper', 'h' => "A Hyperscaler's Guide to Scaling in India", 'url' => 'whitepapers/a-hyperscalers-guide-to-scaling-in-india.pdf', 'img' => $assets_url . '/images/home/hyperscaler-whitepaper-mockup.webp', 'd' => '', 'cta' => 'Read'],
    ['k' => 'Whitepaper', 'h' => '30–100 kW Rack Planning for AI Workloads', 'url' => 'whitepapers/ai-rack-planning-30-100kw.pdf', 'img' => $assets_url . '/images/home/rack-planning-for-ai-workloads.webp', 'd' => '', 'cta' => 'Read'],
    ['k' => 'Whitepaper', 'h' => 'AI-Ready Datacenter Playbook', 'url' => 'whitepapers/the-ai-ready-datacenter-playbook.pdf', 'img' => $assets_url . '/images/home/ai-ready-playbook.webp', 'd' => '', 'cta' => 'Read'],
];
$hv_resources['Case studies']   = $hv_latest('case-studies', 'Case study', 'Read');
$hv_resources['Press releases'] = $hv_latest('press-releases', 'Press release', 'Read');
/* Hide any tab that has nothing to show. */
$hv_resources = array_filter($hv_resources);
?>

    <!-- 08 · STORIES OF LEADERS (old homepage section, restored in place of Customer stories; JS: js/home.v12.js) -->
    <section class="top-section hv hv-stories py-[5rem] md:py-[12rem] xl:py-[14rem] bg-[var(--color-grey-1)] h-[70rem] md:h-[103rem] lg:h-[120rem] xl:h-[auto] relative">
        <div class="hv-stories-head offset [--offsetspan:1] col [--colspan:18] xl:[--colspan:10] px-[2rem] xl:px-[3rem]">
            <?php $hv_head('Customer stories', "Proof, in our customers' words."); ?>
        </div>
        <div class="mx-auto relative z-[88] max-w-[140rem]">
            <div class="mobile-height-reduce px-[3rem] xl:px-[0rem]">
                <h2 id="animatedText" class="relative text-center text-[#d2d9d9] text-5xl font-normal flex flex-wrap items-center justify-center gap-[0rem] md:gap-[0rem] xl:gap-[2.5rem] mt-[1rem] md:mt-[0rem]">
                    <span class="xl:[display:contents!important] text-[3rem] leading-[6.8rem] md:text-[5rem] md:leading-[13rem] lg:leading-[10rem] xl:leading-[normal] xl:text-[8rem]">Stories Of Leaders Who Never Stop At “Good Enough”.</span>
                    <div class="relative aspect-[16/9] max-h-[8.9rem] max-w-[13rem] w-[13rem] md:max-h-[15.8rem] md:max-w-[28rem] md:w-[28rem] xl:max-h-[8.9rem] xl:max-w-[13rem] xl:w-[13rem]">

                        <div id="videoOverlay" class="group relative inset-0 z-[8888888] flex items-center justify-center cursor-pointer">
                            <svg id="playBtn" class="[position:absolute!important] text-white z-20 top-[50%] transform translate-y-[-50%] right-0 left-0 m-auto scale-[0.1]" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="32" cy="32" r="32" class="fill-[var(--color-light-green)] group-hover:fill-[var(--color-dark-green)] transition-colors duration-300"></circle>
                                <polygon points="25,20 25,44 45,32" fill="#ffffff"></polygon>
                            </svg>
                            <img src="<?= $assets_url ?>/images/home/videothumbnail.jpg" alt="video overlay" class="scale-[1] relative left-0 z-0">
                        </div>
                    </div>
                    <span class="second-span text-[3rem] leading-[6.8rem] md:text-[5rem] md:leading-[13rem] lg:leading-[10rem] xl:leading-[normal] xl:text-[8rem] xl:[display:contents!important] ml-[1.5rem]">Innovators Who Create New Possibilities In Their Quest For Excellence.</span>
                </h2>
            </div>
            <div id="reveal-after-zoom" class="opacity-0 transition-opacity duration-700 text-center xl:mt-[18rem] max-w-[125rem] mx-auto">
                <h3 class="font-secondary text-lg md:text-xl xl:text-2xl text-center text-[#000000] px-[2rem] lg:px-[2rem] xl:px-[0rem]">These IT leaders never walk the middle path. They have transformed not just brands, but entire categories with their IT innovation.</h3>
                <div class="mt-[2rem] xl:mt-[3.5rem]">

                        <a href="<?= esc_url(home_url('/case-studies/')); ?>" class="group bg-light-green hover:bg-dark-green text-white inline-flex items-center cursor-pointer gap-1 px-[1rem] desktop:px-[1.5rem] pt-[1.2rem] pb-[0.8rem] desktop:pt-[1.6rem] desktop:pb-[1rem] transition-colors duration-300 desktop:text-lg  fadeInUp" data-delay="0.4"><span class="text-white block text-[1.2rem] leading-[1.2rem] ipad-portrait:text-lg md:text-sm xl:text-lg font-secondary-bold desktop:text-[1.4rem] desktop:leading-[1.8rem] group-hover:text-white shrink-0">DISCOVER THEIR STORIES</span><svg class="fill-white group-hover:fill-white group-hover:animate-horizontalwobble w-[2.5rem] h-[0.8rem] desktop:w-[3.05rem] desktop:h-[1.15rem] shrink-0 mt-[-0.4rem]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32.6 13.1"><path d="M32.6 13.1H0v-2h28.4l-7.7-9.9L22.3 0l10.3 13.1Z"></path></svg>
    </a>

                </div>
            </div>
        </div>
        <span id="videoWrapper" class="hidden opacity-[1] [position:absolute!important] z-[8888] w-[32.5rem] h-[18.1rem] md:w-[70rem] md:h-[39rem] xl:w-[104.5rem] xl:h-[58.5rem] mx-auto left-0 right-0 top-[6.5rem] md:top-[16rem] lg:top-[10rem] xl:top-[8.8rem] overflow-hidden align-middle transition-all duration-300 ease-in-out transform translate-x-0 translate-y-0">
            <iframe id="videoFrame" width="100%" height="100%" src="https://www.youtube.com/embed/4n9aJwPnKkw?autoplay=0&loop=1&playlist=4n9aJwPnKkw&enablejsapi=1" title="YouTube video" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen class="w-full h-full"></iframe>
        </span>
    </section>

    <!-- 10 · CERTIFICATIONS & AWARDS (summary + auto-scrolling badges, layout from the 10 Dec 2026 handover) -->
    <section id="recognition" class="hv stripe-bg py-[5rem] xl:py-[12rem]">
        <div class="offset [--offsetspan:1] col [--colspan:18] xl:[--colspan:10] px-[2rem] xl:px-[3rem]">
            <div class="grid grid-cols-1 xl:grid-cols-2 items-center gap-[4rem] xl:gap-[5rem]">
                <div>
                    <?php $hv_head('Certifications & awards', 'Certified to global standards. Recognised for how we run.', 'Our datacenters are certified to global standards for safety, security, quality and sustainability, and our people and practices have been recognised year after year. Take a closer look at the standards and recognitions that define us.'); ?>
                    <div class="mt-[3.4rem] fadeInUp" data-delay="0.4"><?= $hv_btn('/awards-and-certifications/', 'View all certifications & awards'); ?></div>
                </div>
                <div id="hvAwards" class="hv-aw fadeInUp" data-delay="0.2" role="region" aria-roledescription="carousel" aria-label="Selected certifications and awards">
                    <div class="hv-aw-view">
                        <div class="hv-aw-track">
                            <?php foreach ($hv_awards as $i => $a) : ?>
                            <figure class="hv-aw-tile hv-card" role="group" aria-roledescription="slide" aria-label="<?= ($i + 1) . ' of ' . count($hv_awards); ?>"><img src="<?= $assets_url ?>/<?= esc_attr($a[0]); ?>" alt="<?= esc_attr($a[1]); ?>" loading="lazy"></figure>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="hv-aw-dots">
                        <?php foreach ($hv_awards as $i => $a) : ?><button type="button" aria-label="Show award <?= $i + 1; ?>"<?= $i === 0 ? ' aria-current="true"' : ''; ?>></button><?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 11 · RESOURCES -->
    <section id="resources" class="hv bg-[var(--color-grey-1)] py-[5rem] xl:py-[12rem]">
        <div class="offset [--offsetspan:1] col [--colspan:18] xl:[--colspan:10] px-[2rem] xl:px-[3rem]">
            <?php $hv_head('Insights & resources', 'Research for every stage of your AI build.'); ?>

            <div id="hvResTabs" class="hv-chips mt-[4rem] xl:mt-[4.8rem]" role="tablist" aria-label="Resource types">
                <?php $ri = 0; foreach ($hv_resources as $group => $items) : ?>
                <button type="button" class="hv-chip font-secondary-bold text-sm" role="tab" id="hv-rt-<?= $ri; ?>" aria-controls="hv-rp-<?= $ri; ?>" aria-selected="<?= $ri === 0 ? 'true' : 'false'; ?>" tabindex="<?= $ri === 0 ? '0' : '-1'; ?>"><?= esc_html($group); ?></button>
                <?php $ri++; endforeach; ?>
            </div>
            <?php $ri = 0; foreach ($hv_resources as $group => $items) : $hv_book = $group === 'Whitepapers'; ?>
            <div class="hv-rgrid mt-[2.4rem]" role="tabpanel" id="hv-rp-<?= $ri; ?>" aria-labelledby="hv-rt-<?= $ri; ?>"<?= $ri === 0 ? '' : ' hidden'; ?>>
                <?php foreach ($items as $r) : ?>
                <?php $hv_pdf = substr($r['url'], -4) === '.pdf'; ?><a class="hv-card hv-res" href="<?= esc_url($hv_pdf ? $assets_url . '/' . $r['url'] : $r['url']); ?>"<?= ($hv_pdf || !empty($r['ext'])) ? ' target="_blank" rel="noopener"' : ''; ?>>
                    <?php if (!empty($r['img'])) : ?>
                    <div class="hv-rimg<?= $hv_book ? ' book' : ''; ?>" data-label="<?= esc_attr($r['k']); ?>"><img src="<?= esc_url($r['img']); ?>" alt="" loading="lazy" onerror="this.parentNode.classList.add('ph')"></div>
                    <?php else : ?>
                    <div class="hv-rimg ph" data-label="<?= esc_attr($r['k']); ?>" aria-hidden="true"></div>
                    <?php endif; ?>
                    <p class="hv-who font-secondary-bold"><?= esc_html($r['k']); ?></p>
                    <h3 class="font-primary font-bold text-md xl:text-lg text-black"><?= esc_html($r['h']); ?></h3>
                    <?php if (!empty($r['d'])) : ?><p class="font-secondary text-sm xl:text-md text-[var(--color-gray-2)]"><?= esc_html($r['d']); ?></p><?php endif; ?>
                    <span class="hv-link font-secondary-bold text-sm"><?= esc_html($r['cta']); ?> <?= $hv_half; ?></span>
                </a>
                <?php endforeach; ?>
            </div>
            <?php $ri++; endforeach; ?>
            <div class="mt-[3.4rem]"><?= $hv_btn('/resources/', 'Explore all resources', 'outline'); ?></div>
        </div>
    </section>

    <!-- LIFE AT CTRLS (kept from the previous homepage) -->
    <section
        class="relative bg-[var(--color-grey-1)] md:bg-transparent py-[5rem] md:py-[0rem] relative xl:h-[100vh] before:content-[''] before:w-full before:h-full before:absolute before:top-0 before:left-0 before:bg-[linear-gradient(29deg,_#46b9467f_0%,_#02405980_100%)] before:z-[1] before:hidden md:before:block md:before:opacity-100 before:opacity-0">
        <figure
            class="w-[6rem] sm:w-[4rem] md:w-[7rem] xl:w-[18.4545425rem] absolute top-[46%] sm:top-[56%] md:top-[-0.9rem] xl:top-[-2.5rem] right-[3rem] md:right-[3.3rem] xl:right-[12rem] z-[2]">
            <picture>
                <source srcset="<?= $assets_url ?>/images/home/great-place-work-tag.png" media="(min-width: 750px)">
    
                <img src="<?= $assets_url ?>/images/home/great-place-work-tag-mobile.png" alt="Great place to work"
                    class="w-full">
            </picture>
        </figure>
    
        <div class="relative top-0 left-0 px-[2rem] md:px-0 w-full h-full overflow-hidden">
            <video autoplay loop muted playsinline class="w-full h-full object-cover">
                <source src="<?= $assets_url ?>/videos/life-at-ctrls-v2.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>
        <figcaption
            class="px-[4rem] xl:px-[0rem] pt-[2rem] xl:pt-[0rem] xl:py-[0rem] relative md:absolute z-[2] left-0 right-0 md:top-[50%] transform md:-translate-y-[50%] md:max-w-[50rem] xl:max-w-[104rem] flex md:items-center justify-content-center flex-col gap-[1rem] xl:gap-[3rem] m-0 mx-auto">
            <h6
                class="fadeInUp font-primary text-xl xl:text-5xl text-black md:text-white font-bold max-w-[80%] md:max-w-[35rem] xl:max-w-[80rem] md:text-center">
                Best Place to Work, Eight Years Strong</h6>
            <p class="fadeInUp font-secondary text-sm xl:text-2xl text-black md:text-white md:text-center" data-delay="0.2">
                At CtrlS, innovation and AI fuel our growth - but it’s trust, empathy, and balance that define our culture.
                That’s how we’ve stayed a ‘Best Place to Work’ eight consecutive years in a row.</p>
    
            <a href="/about/careers/"
                class="group bg-light-green hover:bg-dark-green text-white inline-flex items-center cursor-pointer gap-1 px-[1rem] desktop:px-[1.5rem] pt-[1.2rem] pb-[0.8rem] desktop:pt-[1.6rem] desktop:pb-[1rem] transition-colors duration-300 desktop:text-lg  w-[fit-content] fadeInUp"
                data-delay="0.4"><span
                    class="text-white block text-[1.2rem] leading-[1.2rem] ipad-portrait:text-lg md:text-sm xl:text-lg font-secondary-bold desktop:text-[1.4rem] desktop:leading-[1.8rem] group-hover:text-white shrink-0">LIFE
                    @ CtrlS</span><svg
                    class="fill-white group-hover:fill-white group-hover:animate-horizontalwobble w-[2.5rem] h-[0.8rem] desktop:w-[3.05rem] desktop:h-[1.15rem] shrink-0 mt-[-0.4rem]"
                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32.6 13.1">
                    <path d="M32.6 13.1H0v-2h28.4l-7.7-9.9L22.3 0l10.3 13.1Z"></path>
                </svg>
            </a>
        </figcaption>
    
        <svg class="hidden md:block dottedpattern md:w-[8rem] xl:w-[15rem] left-[4rem] absolute bottom-[4rem] z-[44]"
            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 227.8 172.2">
            <path
                d="M8.1 0H0v8.1h8.1V0Zm0 54.7H0v8.1h8.1v-8.1Zm0 54.7H0v8.1h8.1v-8.1Zm0 54.6H0v8.1h8.1V164Zm44-164H44v8.1h8.1V0ZM96 0h-8.1v8.1H96V0Zm43.9 0h-8.1v8.1h8.1V0Zm43.9 0h-8.1v8.1h8.1V0Zm44 0h-8.1v8.1h8.1V0ZM52.1 54.7H44v8.1h8.1v-8.1Zm43.9 0h-8.1v8.1H96v-8.1Zm43.9 0h-8.1v8.1h8.1v-8.1Zm43.9 0h-8.1v8.1h8.1v-8.1Zm44 0h-8.1v8.1h8.1v-8.1ZM52.1 109.4H44v8.1h8.1v-8.1Zm43.9 0h-8.1v8.1H96v-8.1Zm43.9 0h-8.1v8.1h8.1v-8.1Zm43.9 0h-8.1v8.1h8.1v-8.1Zm44 0h-8.1v8.1h8.1v-8.1ZM52.1 164H44v8.1h8.1V164Zm43.9 0h-8.1v8.1H96V164Zm43.9 0h-8.1v8.1h8.1V164Zm43.9 0h-8.1v8.1h8.1V164Zm44 0h-8.1v8.1h8.1V164Z"
                style="fill:#fff"></path>
        </svg>
    
    
        <svg class="hidden md:block md:w-[15rem] xl:w-[25rem] right-[0rem] absolute bottom-[4rem] z-[44]"
            viewBox="0 0 450 148" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect y="89" width="300" height="59" fill="black"></rect>
            <rect x="300" y="59" width="150" height="30" fill="#46B946"></rect>
            <rect x="162.5" y="0.5" width="137" height="58" stroke="white"></rect>
        </svg>
    </section>

    <!-- FINAL CTA: same white striped layout, new text and buttons -->
    <section id="contact" class="py-[5rem] xl:py-[12rem] stripe-bg">
        <div class="offset [--offsetspan:1] px-[2rem] xl:px-[3rem] flex flex-col items-start gap-[1rem] md:gap-[3rem]">
            <h2 class="hv-final-h fadeInUp font-primary font-bold text-black md:max-w-[70%]">Scale AI <span class="text-[var(--color-light-green)]">in India.</span></h2>
            <p class="font-secondary text-sm xl:text-lg text-[var(--color-gray-2)] xl:max-w-[80rem] fadeInUp" data-delay="0.2">Tell us your workload. We’ll show you the hall, the power and the timeline.</p>
            <div class="hv-final-ctas fadeInUp" data-delay="0.4">
                <?= $hv_btn('/contact-us/', 'Talk to an expert'); ?>
                <?= $hv_btn('/data-centers-in-india/', 'Book a site visit', 'outline'); ?>
                <?= str_replace('href="/hv-dummy/"', 'role="button" aria-disabled="true"', $hv_btn('/hv-dummy/', 'Explore whitepapers', 'outline')); /* dummy button for now: no link, does nothing on click */ ?>
            </div>
        </div>
    </section>

    <script src="<?= $assets_url ?>/js/home.v12.js" defer></script>

<?php include('footer.php')?>
