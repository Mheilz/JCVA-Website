<!DOCTYPE html>
<html lang="en">

<head>
  <title>JC VA Agency Philippines</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description"
    content="JC VA Agency Philippines provides professional virtual assistant services to help businesses streamline operations, increase productivity, and manage tasks efficiently. Let our expert VAs handle your administrative, marketing, and customer service needs.">
  <meta name="keywords"
    content="virtual assistant services, professional VA, business support, administrative assistance, virtual assistants, remote assistant, marketing support, customer service outsourcing, virtual assistant agency">

  <!-- Favicons -->
  <link href="assets/img/jc-favicon.png" rel="icon">
  <link href="assets/img/jc-apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap"
    rel="stylesheet" />

  <style>
    * {
      box-sizing: border-box;
    }

    html,
    body {
      margin: 0;
      min-height: 100%;
      background: #10151d;
      color: #f6f8fb;
      font-family: "DM Sans", sans-serif;
    }

    .stage {
      --mint: #8fe0c3;
      position: relative;
      isolation: isolate;
      min-height: 680px;
      height: 100svh;
      overflow: hidden;
      background: radial-gradient(ellipse at 50% 48%,
          #202b38 0,
          #131b26 38%,
          #10151d 78%);
    }

    .grain {
      position: absolute;
      inset: 0;
      z-index: -1;
      opacity: 0.11;
      pointer-events: none;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 180 180' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.82' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.24'/%3E%3C/svg%3E");
    }

    .gridbg {
      position: absolute;
      inset: 0;
      z-index: -1;
      opacity: 0.12;
      background-image:
        linear-gradient(#ffffff0d 1px, transparent 1px),
        linear-gradient(90deg, #ffffff0d 1px, transparent 1px);
      background-size: 64px 64px;
      mask-image: radial-gradient(ellipse, black 10%, transparent 75%);
    }

    @keyframes breathe {
      to {
        transform: translate(8vw, -5vh) scale(1.12);
        opacity: 0.22;
      }
    }

    .orb {
      position: absolute;
      z-index: -1;
      width: 48vw;
      aspect-ratio: 1;
      border-radius: 50%;
      filter: blur(80px);
      opacity: 0.12;
      animation: breathe 9s ease-in-out infinite alternate;
    }

    .orb.a {
      background: #3da888;
      left: -24vw;
      top: 5vh;
    }

    .orb.b {
      background: #536fd1;
      right: -24vw;
      bottom: -18vh;
      animation-delay: -5s;
    }

    .sequence {
      position: absolute;
      inset: 0;
      display: grid;
      place-items: center;
      padding: 80px 6vw 78px;
    }

    .scene {
      position: absolute;
      width: min(1120px, 88vw);
      height: min(620px, 72vh);
      min-height: 390px;
      opacity: 0;
      transform: scale(0.96);
      filter: blur(4px);
      animation: scene 28s linear infinite;
      animation-delay: var(--delay, 0s);
      pointer-events: none;
    }

    .scene:nth-child(1) {
      --delay: 0s;
    }

    .scene:nth-child(2) {
      --delay: 5.6s;
    }

    .scene:nth-child(3) {
      --delay: 11.2s;
    }

    .scene:nth-child(4) {
      --delay: 16.8s;
    }

    .scene:nth-child(5) {
      --delay: 22.4s;
    }

    @keyframes scene {

      0%,
      2% {
        opacity: 0;
        transform: scale(0.96);
        filter: blur(4px);
      }

      5%,
      18% {
        opacity: 1;
        transform: scale(1);
        filter: blur(0);
      }

      21%,
      100% {
        opacity: 0;
        transform: scale(1.035);
        filter: blur(4px);
      }
    }

    .copy {
      font-family: Manrope, sans-serif;
    }

    .mint {
      color: #8fe0c3;
    }

    .board {
      position: relative;
      overflow: hidden;
      border: 1px solid #ffffff24;
      border-radius: 22px;
      background: linear-gradient(135deg, #202c3bf0, #141d28e8);
      box-shadow:
        0 35px 100px #0006,
        inset 0 1px #ffffff17;
    }

    .board:before {
      content: "";
      position: absolute;
      inset: 0 0 auto;
      height: 42px;
      border-bottom: 1px solid #ffffff13;
      background: #ffffff08;
    }

    .board-top {
      position: absolute;
      inset: 0 0 auto;
      height: 42px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #95a1b0;
      font-size: 9px;
      letter-spacing: 0.14em;
    }

    .lights {
      position: absolute;
      top: 17px;
      left: 17px;
      display: flex;
      gap: 6px;
    }

    .lights i {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: #697482;
    }

    .board-content {
      position: absolute;
      inset: 56px 18px 18px;
    }

    .note {
      animation: float 4s ease-in-out infinite;
    }

    .note:nth-child(2) {
      animation-delay: -1s;
    }

    .note:nth-child(3) {
      animation-delay: -2s;
    }

    .note:nth-child(4) {
      animation-delay: -0.5s;
    }

    .note:nth-child(5) {
      animation-delay: -1.5s;
    }

    @keyframes float {
      50% {
        transform: translateY(-6px);
      }
    }

    .note b,
    .result b,
    .routecard b {
      display: block;
      color: #8fe0c3;
      font-size: 10px;
      letter-spacing: 0.08em;
      text-transform: uppercase;
    }

    .note small {
      display: block;
      margin-top: 7px;
      color: #9caaba;
      font-size: 9px;
    }

    .gather .note {
      animation-name: gather;
    }

    .gather .note:nth-child(1) {
      --x: 25px;
      --y: 15px;
    }

    .gather .note:nth-child(2) {
      --x: 0px;
      --y: 8px;
    }

    .gather .note:nth-child(3) {
      --x: -25px;
      --y: 15px;
    }

    .gather .note:nth-child(4) {
      --x: 15px;
      --y: -10px;
    }

    .gather .note:nth-child(5) {
      --x: -15px;
      --y: -10px;
    }

    @keyframes gather {

      0%,
      15% {
        translate: 0 0;
        opacity: 0.85;
      }

      52%,
      73% {
        translate: var(--x) var(--y);
        opacity: 1;
      }

      100% {
        translate: 0 0;
        opacity: 0.85;
      }
    }

    .task {
      opacity: 0;
      animation: taskin 5.6s ease-in-out infinite;
    }

    .gather .task {
      animation-name: taskin;
    }

    @keyframes taskin {

      0%,
      43% {
        opacity: 0;
        scale: 0.9;
      }

      52%,
      75% {
        opacity: 1;
        scale: 1;
      }

      100% {
        opacity: 0;
        scale: 1.03;
      }
    }

    .result {
      opacity: 0;
      animation: pop 3.2s ease both infinite;
      animation-delay: var(--d, 0s);
    }

    @keyframes pop {

      0%,
      20% {
        opacity: 0;
        transform: translateY(12px);
      }

      45%,
      80% {
        opacity: 1;
        transform: translateY(0);
      }

      100% {
        opacity: 0;
      }
    }

    .chip {
      opacity: 0;
      animation: chipin 4s ease both infinite;
      animation-delay: var(--d, 0s);
    }

    @keyframes chipin {

      0%,
      20% {
        opacity: 0;
        transform: translateY(10px) scale(0.95);
      }

      40%,
      80% {
        opacity: 1;
        transform: none;
      }

      100% {
        opacity: 0;
      }
    }

    .chip:before {
      content: "";
      display: inline-block;
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background: var(--c, #8fe0c3);
      margin: 0 7px 1px 0;
    }

    .step-icon {
      animation: stepglow 4s ease-in-out infinite;
    }

    @keyframes stepglow {

      0%,
      100% {
        border-color: #ffffff28;
        box-shadow: 0 10px 30px #0004;
      }

      50% {
        border-color: #8fe0c377;
        box-shadow: 0 0 30px #8fe0c340;
      }
    }

    .connector:after {
      content: "";
      position: absolute;
      top: -2px;
      left: 0;
      width: 6px;
      height: 5px;
      border-radius: 50%;
      background: white;
      box-shadow: 0 0 14px 4px #8fe0c3;
      animation: travel 3s linear infinite;
    }

    @keyframes travel {
      to {
        left: 100%;
      }
    }

    .route path {
      fill: none;
      stroke: #8fe0c36b;
      stroke-width: 2;
      stroke-dasharray: 7 8;
      animation: dash 8s linear infinite;
    }

    .route circle {
      fill: #8fe0c3;
      filter: drop-shadow(0 0 7px #8fe0c3);
    }

    .route .moving {
      animation: move 5s ease-in-out infinite;
    }

    @keyframes dash {
      to {
        stroke-dashoffset: -120;
      }
    }

    @keyframes move {
      0% {
        cx: 60;
        cy: 155;
      }

      30% {
        cx: 230;
        cy: 65;
      }

      62% {
        cx: 405;
        cy: 125;
      }

      100% {
        cx: 570;
        cy: 48;
      }
    }

    .brand-in {
      animation: brandin 4s ease both infinite;
    }

    .brand-ring:after {
      content: "";
      position: absolute;
      inset: -8px;
      border: 1px solid #8fe0c355;
      border-radius: 30px;
      animation: ring 3s ease-out infinite;
    }

    @keyframes ring {
      to {
        transform: scale(1.25);
        opacity: 0;
      }
    }

    @keyframes brandin {

      0%,
      12% {
        opacity: 0;
        transform: translateY(20px) scale(0.95);
      }

      30%,
      100% {
        opacity: 1;
        transform: none;
      }
    }

    .tag-in {
      animation: tagin 4s ease both infinite;
    }

    @keyframes tagin {

      0%,
      30% {
        opacity: 0;
        transform: translateY(10px);
      }

      48%,
      100% {
        opacity: 1;
        transform: none;
      }
    }

    .progress i {
      display: block;
      height: 100%;
      width: 0;
      background: #8fe0c3;
      animation: progress 28s linear infinite;
    }

    @keyframes progress {
      to {
        width: 100%;
      }
    }

    .paused * {
      animation-play-state: paused !important;
    }

    .replay .scene,
    .replay .progress i {
      animation-name: none !important;
    }

    .replay .scene:first-child {
      opacity: 1;
      filter: none;
      transform: none;
      pointer-events: auto;
    }

    .replay .scene:nth-child(n + 2) {
      opacity: 0;
    }

    .replay .progress i {
      width: 0;
    }

    @media (max-width: 700px) {
      .stage {
        min-height: 700px;
      }

      .sequence {
        padding: 92px 5vw 86px;
      }

      .scene {
        width: 90vw;
        height: min(610px, 72vh);
        min-height: 500px;
      }

      .scene-layout {
        grid-template-columns: 1fr !important;
        align-content: center;
        gap: 18px !important;
      }

      .scene-copy {
        max-width: 100%;
      }

      .scene-copy h1 {
        font-size: clamp(34px, 9vw, 48px) !important;
      }

      .scene-copy p {
        font-size: 13px !important;
      }

      .board {
        height: 310px !important;
      }

      .board-content {
        inset: 52px 10px 10px;
      }

      .note {
        padding: 8px !important;
        font-size: 10px !important;
      }

      .note small {
        font-size: 8px;
      }

      .workflow {
        gap: 2px !important;
      }

      .step-label {
        font-size: 9px !important;
      }

      .step-small {
        font-size: 8px !important;
      }

      .step-icon {
        width: 43px !important;
        height: 43px !important;
        border-radius: 13px !important;
      }

      .route-card {
        width: 112px !important;
        padding: 8px !important;
        font-size: 9px !important;
      }

      .topline {
        top: 20px !important;
        left: 5% !important;
        right: 5% !important;
        font-size: 8px !important;
        letter-spacing: 0.14em !important;
      }

      .controls {
        right: 5% !important;
        bottom: 24px !important;
      }

      .hint {
        display: none !important;
      }

      .progress {
        bottom: 17px !important;
        left: 5% !important;
        right: 5% !important;
      }
    }

    @media (max-width: 390px) {
      .board {
        height: 290px !important;
      }

      .board-content {
        inset: 51px 7px 8px;
      }

      .gather-grid {
        gap: 5px !important;
      }

      .note {
        min-height: 67px !important;
      }

      .service-results {
        gap: 5px !important;
      }

      .result {
        padding: 8px !important;
        font-size: 9px !important;
      }

      .chip {
        padding: 6px 8px !important;
        font-size: 9px !important;
      }

      .workflow {
        width: 100% !important;
      }

      .route-card {
        width: 98px !important;
      }

      .rc2 {
        left: 25% !important;
      }

      .rc3 {
        right: 10% !important;
      }

      .rc4 {
        right: 0 !important;
      }

      .scene-copy .eyebrow {
        font-size: 9px !important;
      }
    }

    @media (prefers-reduced-motion: reduce) {

      .orb,
      .scene,
      .note,
      .task,
      .result,
      .chip,
      .step-icon,
      .connector:after,
      .route path,
      .route .moving,
      .brand-in,
      .brand-ring:after,
      .tag-in,
      .progress i {
        animation: none !important;
      }

      .scene {
        display: none;
        opacity: 1;
        filter: none;
        transform: none;
      }

      .scene:first-child {
        display: grid;
      }

      .note,
      .task,
      .result,
      .chip {
        opacity: 1;
        translate: none;
        transform: none;
      }

      .task {
        display: none;
      }
    }

    @font-face {
      font-family: 'Agency';
      src: url('assets/fonts/Agency.ttf') format('truetype');
      font-weight: normal;
      font-style: normal;
    }

    .jcva_logo {
      font-family: 'Agency', sans-serif;
      color: #848482;
      font-size: 24px;
      font-weight: normal;
      font-style: normal;
    }

    .justified-text {
      text-align: justify;
    }

    select.form-control {
      appearance: none;
      -webkit-appearance: none;
      -moz-appearance: none;
      background: #fff url("data:image/svg+xml;utf8,<svg fill='%23000' height='24' viewBox='0 0 24 24' width='24' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/></svg>") no-repeat right 10px center;
      background-size: 16px 16px;
      padding-right: 35px;
      border-radius: 6px;
      border: 1px solid #ced4da;
      cursor: pointer;
    }

    select.form-control:focus {
      outline: none;
      border-color: #0d6efd;
      box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    }

    @keyframes float {

      0%,
      100% {
        transform: translateY(0) rotate(-2deg)
      }

      50% {
        transform: translateY(-12px) rotate(1deg)
      }
    }

    @keyframes pulseGlow {

      0%,
      100% {
        opacity: .45;
        transform: scale(.94)
      }

      50% {
        opacity: .8;
        transform: scale(1.06)
      }
    }

    @keyframes drift {
      from {
        transform: translateX(-8px)
      }

      to {
        transform: translateX(8px)
      }
    }

    .float-card {
      animation: float 5s ease-in-out infinite
    }

    .float-card.delay {
      animation-delay: -2.4s
    }

    .glow {
      animation: pulseGlow 7s ease-in-out infinite
    }

    .drift {
      animation: drift 4s ease-in-out infinite alternate
    }

    .tab-panel[hidden] {
      display: none
    }

    .tab-panel {
      animation: panelIn .45s cubic-bezier(.2, .8, .2, 1) both
    }

    @keyframes panelIn {
      from {
        opacity: 0;
        transform: translateY(12px)
      }

      to {
        opacity: 1;
        transform: translateY(0)
      }
    }

    @media(prefers-reduced-motion:reduce) {

      *,
      *::before,
      *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        scroll-behavior: auto !important;
        transition-duration: .01ms !important
      }
    }

    @keyframes bob {

      0%,
      100% {
        transform: translateY(0) rotate(-2deg)
      }

      50% {
        transform: translateY(-9px) rotate(2deg)
      }
    }

    @keyframes orbit {
      to {
        transform: rotate(360deg)
      }
    }

    @keyframes reveal {
      from {
        opacity: 0;
        transform: translateY(18px)
      }

      to {
        opacity: 1;
        transform: translateY(0)
      }
    }

    .value-card {
      transform-style: preserve-3d;
      will-change: transform
    }

    .value-card:hover .art {
      transform: translateZ(32px) scale(1.06)
    }

    .art {
      transition: transform .4s cubic-bezier(.2, .8, .2, 1)
    }

    .bob {
      animation: bob 5s ease-in-out infinite
    }

    .bob-delay {
      animation: bob 5.8s ease-in-out -2.7s infinite
    }

    .orbit {
      animation: orbit 24s linear infinite
    }

    .value-card:hover .orbit {
      animation-duration: 8s
    }

    .copy-reveal {
      animation: reveal .55s ease both
    }

    @media(prefers-reduced-motion:reduce) {

      *,
      *::before,
      *:after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        scroll-behavior: auto !important;
        transition-duration: .01ms !important
      }
    }

    @keyframes enter {
      from {
        opacity: 0;
        transform: translateY(18px) scale(.98)
      }

      to {
        opacity: 1;
        transform: translateY(0) scale(1)
      }
    }

    @keyframes orbit {
      to {
        transform: rotate(360deg)
      }
    }

    .service-card {
      animation: enter .6s cubic-bezier(.2, .8, .2, 1) both;
      transform-style: preserve-3d;
      will-change: transform
    }

    .service-card::before {
      content: "";
      position: absolute;
      inset: 0;
      pointer-events: none;
      opacity: 0;
      background: radial-gradient(260px circle at var(--mx, 50%) var(--my, 50%), var(--glow), transparent 72%);
      transition: opacity .3s
    }

    .service-card:hover::before {
      opacity: 1
    }

    .service-icon {
      transform: translateZ(24px);
      transition: transform .35s cubic-bezier(.2, .8, .2, 1)
    }

    .service-card:hover .service-icon {
      transform: translateZ(38px) rotate(-6deg) scale(1.08)
    }

    .orbit-ring {
      animation: orbit 22s linear infinite
    }

    .service-card:hover .orbit-ring {
      animation-duration: 8s
    }

    @media(prefers-reduced-motion:reduce) {

      *,
      *::before,
      *:after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        scroll-behavior: auto !important;
        transition-duration: .01ms !important
      }
    }

    @keyframes profileIn {
      from {
        opacity: 0;
        transform: translateY(12px)
      }

      to {
        opacity: 1;
        transform: translateY(0)
      }
    }

    @keyframes floatOrb {

      0%,
      100% {
        transform: translateY(0) scale(1)
      }

      50% {
        transform: translateY(-10px) scale(1.035)
      }
    }

    .profile-copy {
      animation: profileIn .45s ease both
    }

    .portrait-glow {
      animation: floatOrb 7s ease-in-out infinite
    }

    .team-tab[aria-selected="true"] .thumb-ring {
      box-shadow: 0 0 0 2px #0f766e, 0 0 0 5px #ccfbf1
    }

    .member-strip {
      scrollbar-width: thin;
      scrollbar-color: #cbd5e1 transparent
    }

    @media(prefers-reduced-motion:reduce) {

      *,
      *::before,
      *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        scroll-behavior: auto !important;
        transition-duration: .01ms !important
      }
    }

    .partner-card {
      --brand: #b5abf5;
      --wash: #110e24;
      transform-style: preserve-3d;
      will-change: transform;
    }

    .partner-card::before {
      content: "";
      position: absolute;
      inset: -1px;
      z-index: -1;
      opacity: .7;
      background: radial-gradient(280px circle at var(--mx, 50%) var(--my, 50%), color-mix(in srgb, var(--brand) 38%, transparent), transparent 70%);
    }

    .partner-card::after {
      content: "";
      position: absolute;
      inset: 0;
      border-radius: inherit;
      background: linear-gradient(120deg, #ffffff0d, transparent 20%);
      pointer-events: none;
    }

    .partner-card:nth-child(2) {
      --brand: #0fb8e2;
      --wash: #0c8ba1
    }

    .partner-card:nth-child(3) {
      --brand: #000a61;
      --wash: #272d8a
    }

    .partner-card:nth-child(4) {
      --brand: #001679;
      --wash: #2f6fd4
    }

    .partner-card:nth-child(5) {
      --brand: #db5c07;
      --wash: #814909
    }

    .partner-card:nth-child(6) {
      --brand: #4c00da;
      --wash: #1e0491
    }

    .partner-card:nth-child(7) {
      --brand: #065c19;
      --wash: #11aa37
    }

    .partner-card:nth-child(8) {
      --brand: #09889e;
      --wash: #0a3f63
    }

    .partner-card:nth-child(9) {
      --brand: #09beaf;
      --wash: #07665e;
    }

    .partner-card:nth-child(10) {
      --brand: #043886;
      --wash: #1156be
    }

    .partner-card:nth-child(11) {
      --brand: #b5abf5;
      --wash: #110e24
    }

    .partner-card:nth-child(12) {
      --brand: #0f6cd6;
      --wash: #040c18
    }

    .partner-card:nth-child(13) {
      --brand: #353636;
      --wash: #19191a
    }

    .partner-card:nth-child(14) {
      --brand: #0a65af;
      --wash: #063052
    }

    .partner-card:nth-child(15) {
      --brand: #043886;
      --wash: #1156be
    }


    /* Alternate logo direction: a clean circular seal keeps each partner recognizable
       while giving the grid a consistent left edge at every screen size. */
    .partner-card {
      justify-content: flex-start !important;
    }

    .partner-mark {
      position: relative;
      color: #f8fbff;
      background: linear-gradient(145deg, var(--brand), var(--wash));
      border: 1px solid color-mix(in srgb, var(--brand) 65%, white);
      border-radius: 50% !important;
      box-shadow: 0 0 0 4px color-mix(in srgb, var(--brand) 14%, transparent),
        0 12px 22px #0005, inset 0 1px #ffffff45;
      transform: translateZ(42px);
    }

    .partner-mark::before {
      content: "";
      position: absolute;
      inset: 5px;
      border: 1px solid #ffffff65;
      border-radius: 50%;
      pointer-events: none;
    }

    .partner-copy {
      transform: translateZ(25px);
    }

    @media(prefers-reduced-motion:reduce) {

      *,
      *::before,
      *::after {
        scroll-behavior: auto !important;
        transition: none !important
      }
    }
  </style>

</head>

<body class="index-page antialiased">

  <main class="stage" id="stage">
    <div class="orb a"></div>
    <div class="orb b"></div>
    <div class="gridbg"></div>
    <div class="grain"></div>
    <header
      class="topline absolute left-[7%] right-[7%]  z-10 flex items-center justify-between text-[10px] tracking-[.22em] text-slate-400 uppercase max-sm:top-5 max-sm:left-[5%] max-sm:right-[5%]">
      <span>
        <img src="assets/img/JCVA-removebg-preview.png" alt="JC VA Agency logo"
          class="h-12 w-12 sm:h-14 sm:w-14 xl:h-[200px] xl:w-[200px] object-contain" />
      </span><span>Good people.
        Great
        support.</span>
    </header>
    <div class="sequence">
      <!-- Scene 1 -->
      <section class="scene gather grid grid-cols-2 items-center gap-10" aria-label="Organizing the day">
        <div class="scene-copy">
          <div class="eyebrow text-[11px] font-bold uppercase tracking-[.24em] text-[#8fe0c3]">
            01 — Organizing the day
          </div>
          <h1 class="copy mt-5 text-[clamp(38px,5vw,62px)] font-bold leading-[1.04] tracking-[-.05em]">
            From scattered<br />to
            <em class="not-italic text-[#8fe0c3]">sorted.</em>
          </h1>
          <p class="mt-5 max-w-lg text-[clamp(14px,1.45vw,17px)] text-slate-300">
            A dozen little requests. One clear plan for the day.
          </p>
        </div>
        <div class="board h-[390px]">
          <div class="lights"><i></i><i></i><i></i></div>
          <div class="board-top">TODAY'S INBOX</div>
          <div class="board-content gather-grid grid grid-cols-3 grid-rows-2 gap-3">
            <div class="note rounded-xl border border-white/10 bg-white/[.06] p-3 text-xs text-slate-100">
              <b>Client note</b>Book a call for Thursday<small>9:12 AM · Email</small>
            </div>
            <div class="note rounded-xl border border-white/10 bg-white/[.06] p-3 text-xs text-slate-100">
              <b>Quick task</b>Update the product listings<small>9:18 AM · Message</small>
            </div>
            <div class="note rounded-xl border border-white/10 bg-white/[.06] p-3 text-xs text-slate-100">
              <b>Reminder</b>Reply to new inquiries<small>9:27 AM · Inbox</small>
            </div>
            <div class="note rounded-xl border border-white/10 bg-white/[.06] p-3 text-xs text-slate-100">
              <b>Content idea</b>Share this week's new arrivals<small>9:34 AM · Voice note</small>
            </div>
            <div class="note rounded-xl border border-white/10 bg-white/[.06] p-3 text-xs text-slate-100">
              <b>Follow up</b>Confirm the property viewing<small>9:42 AM · Message</small>
            </div>
            <div class="task col-span-3 flex items-center gap-3 rounded-xl bg-slate-100 p-3 text-slate-900 shadow-xl">
              <span
                class="grid h-7 w-7 place-items-center rounded-lg bg-emerald-100 font-bold text-emerald-700">✓</span><span><strong
                  class="text-sm">Today's priorities are ready</strong><small class="block text-slate-500">5 requests
                  organized into a clear task list</small></span>
            </div>
          </div>
        </div>
      </section>
      <!-- Scene 2 -->
      <section class="scene grid grid-cols-2 items-center gap-10" aria-label="Finding the right support">
        <div class="scene-copy">
          <div class="eyebrow text-[11px] font-bold uppercase tracking-[.24em] text-[#8fe0c3]">
            02 — Finding the right support
          </div>
          <h1 class="copy mt-5 text-[clamp(38px,5vw,62px)] font-bold leading-[1.04] tracking-[-.05em]">
            The right help,<br /><em class="not-italic text-[#8fe0c3]">right away.</em>
          </h1>
          <p class="mt-5 max-w-lg text-[clamp(14px,1.45vw,17px)] text-slate-300">
            One smart search connects each need to a JCVA specialist.
          </p>
        </div>
        <div class="board h-[390px]">
          <div class="lights"><i></i><i></i><i></i></div>
          <div class="board-top">JCVA SERVICE MATCH</div>
          <div class="board-content">
            <div class="flex h-12 items-center gap-3 rounded-xl bg-slate-100 px-4 text-sm text-slate-600 shadow-lg">
              <span
                class="relative h-4 w-4 rounded-full border-2 border-slate-400 after:absolute after:-bottom-1 after:-right-1 after:h-2 after:w-0.5 after:rotate-[-45deg] after:bg-slate-400"></span>Find
              support for today's priorities…
            </div>
            <div class="service-results mt-5 grid grid-cols-3 gap-3">
              <div class="result rounded-xl border border-white/10 bg-white/[.07] p-3 text-[11px]" style="--d: 0s">
                <b>Customer care</b><span>Reply to new inquiries</span>
              </div>
              <div class="result rounded-xl border border-white/10 bg-white/[.07] p-3 text-[11px]" style="--d: 0.3s">
                <b>Social media</b><span>Share this week's arrivals</span>
              </div>
              <div class="result rounded-xl border border-white/10 bg-white/[.07] p-3 text-[11px]" style="--d: 0.6s">
                <b>Real estate VA</b><span>Confirm property viewing</span>
              </div>
            </div>
            <div class="mt-5 flex flex-wrap justify-center gap-2">
              <span class="chip rounded-lg border border-white/15 bg-white/[.06] px-3 py-2 text-[10px]"
                style="--d: 0.1s; --c: #8fe0c3">Administrative support</span><span
                class="chip rounded-lg border border-white/15 bg-white/[.06] px-3 py-2 text-[10px]"
                style="--d: 0.25s; --c: #a8c9ff">Customer care</span><span
                class="chip rounded-lg border border-white/15 bg-white/[.06] px-3 py-2 text-[10px]"
                style="--d: 0.4s; --c: #d4bdff">Social media</span><span
                class="chip rounded-lg border border-white/15 bg-white/[.06] px-3 py-2 text-[10px]"
                style="--d: 0.55s; --c: #8fe0c3">Content marketing</span><span
                class="chip rounded-lg border border-white/15 bg-white/[.06] px-3 py-2 text-[10px]"
                style="--d: 0.7s; --c: #a8c9ff">E-commerce support</span><span
                class="chip rounded-lg border border-white/15 bg-white/[.06] px-3 py-2 text-[10px]"
                style="--d: 0.85s; --c: #d4bdff">Personal assistance</span><span
                class="chip rounded-lg border border-white/15 bg-white/[.06] px-3 py-2 text-[10px]"
                style="--d: 1s; --c: #8fe0c3">Real estate VA</span><span
                class="chip rounded-lg border border-white/15 bg-white/[.06] px-3 py-2 text-[10px]"
                style="--d: 1.15s; --c: #a8c9ff">Specialized services</span>
            </div>
          </div>
        </div>
      </section>
      <!-- Scene 3 -->
      <section class="scene grid grid-cols-2 items-center gap-10" aria-label="Coordinating the work">
        <div class="scene-copy">
          <div class="eyebrow text-[11px] font-bold uppercase tracking-[.24em] text-[#8fe0c3]">
            03 — Coordinating the work
          </div>
          <h1 class="copy mt-5 text-[clamp(38px,5vw,62px)] font-bold leading-[1.04] tracking-[-.05em]">
            Every detail,<br /><em class="not-italic text-[#8fe0c3]">in sync.</em>
          </h1>
          <p class="mt-5 max-w-lg text-[clamp(14px,1.45vw,17px)] text-slate-300">
            The right people, connected in one smooth workflow.
          </p>
        </div>
        <div class="board h-[390px]">
          <div class="lights"><i></i><i></i><i></i></div>
          <div class="board-top">A CONNECTED JCVA WORKFLOW</div>
          <div class="board-content flex flex-col justify-center">
            <div class="workflow relative grid grid-cols-4 items-center gap-2 text-center">
              <div
                class="connector absolute left-[12%] right-[12%] top-8 h-px bg-gradient-to-r from-[#8fe0c3] via-[#7895dd] to-[#d4bdff]">
              </div>
              <div class="step relative z-[1]">
                <div
                  class="step-icon mx-auto mb-3 grid h-[66px] w-[66px] place-items-center rounded-[20px] border border-white/15 bg-[#202c39] text-2xl text-[#8fe0c3]">
                  ⌑
                </div>
                <label class="step-label text-xs text-slate-200">Admin</label><small
                  class="step-small mt-1 block text-[10px] text-slate-400">Organize</small>
              </div>
              <div class="step relative z-[1]">
                <div
                  class="step-icon mx-auto mb-3 grid h-[66px] w-[66px] place-items-center rounded-[20px] border border-white/15 bg-[#202c39] text-2xl text-[#8fe0c3]"
                  style="animation-delay: 0.6s">
                  ♡
                </div>
                <label class="step-label text-xs text-slate-200">Customer care</label><small
                  class="step-small mt-1 block text-[10px] text-slate-400">Respond</small>
              </div>
              <div class="step relative z-[1]">
                <div
                  class="step-icon mx-auto mb-3 grid h-[66px] w-[66px] place-items-center rounded-[20px] border border-white/15 bg-[#202c39] text-2xl text-[#8fe0c3]"
                  style="animation-delay: 1.2s">
                  ✳
                </div>
                <label class="step-label text-xs text-slate-200">Content &amp; social</label><small
                  class="step-small mt-1 block text-[10px] text-slate-400">Engage</small>
              </div>
              <div class="step relative z-[1]">
                <div
                  class="step-icon mx-auto mb-3 grid h-[66px] w-[66px] place-items-center rounded-[20px] border border-white/15 bg-[#202c39] text-2xl text-[#8fe0c3]"
                  style="animation-delay: 1.8s">
                  ↗
                </div>
                <label class="step-label text-xs text-slate-200">Commerce &amp; more</label><small
                  class="step-small mt-1 block text-[10px] text-slate-400">Grow</small>
              </div>
            </div>
            <p class="mt-8 text-center text-[9px] tracking-[.1em] text-slate-500">
              PERSONAL ASSISTANCE · REAL ESTATE VA · SPECIALIZED SERVICES
            </p>
          </div>
        </div>
      </section>
      <!-- Scene 4 -->
      <section class="scene grid grid-cols-2 items-center gap-10" aria-label="Moving work forward">
        <div class="scene-copy">
          <div class="eyebrow text-[11px] font-bold uppercase tracking-[.24em] text-[#8fe0c3]">
            04 — Moving work forward
          </div>
          <h1 class="copy mt-5 text-[clamp(38px,5vw,62px)] font-bold leading-[1.04] tracking-[-.05em]">
            A clear path<br />to
            <em class="not-italic text-[#8fe0c3]">done.</em>
          </h1>
          <p class="mt-5 max-w-lg text-[clamp(14px,1.45vw,17px)] text-slate-300">
            From the first request to the final follow-through.
          </p>
        </div>
        <div class="board h-[390px]">
          <div class="lights"><i></i><i></i><i></i></div>
          <div class="board-top">REQUEST → COMPLETION</div>
          <div class="board-content">
            <svg class="route absolute inset-[5%_5%_5%_5%] h-[90%] w-[90%]" viewBox="0 0 640 220"
              preserveAspectRatio="none">
              <path d="M60 155 C130 155 160 65 230 65 S335 125 405 125 S500 48 570 48" />
              <circle cx="60" cy="155" r="7" />
              <circle cx="230" cy="65" r="6" />
              <circle cx="405" cy="125" r="6" />
              <circle cx="570" cy="48" r="7" />
              <circle class="moving" cx="60" cy="155" r="4" />
            </svg>
            <div
              class="route-card rc1 absolute bottom-[7%] left-[2%] w-[130px] rounded-xl border border-white/10 bg-[#1d2936] p-3 text-[10px] shadow-xl">
              <b>01 · Request</b>New inquiry received
            </div>
            <div
              class="route-card rc2 absolute left-[32%] top-[4%] w-[130px] rounded-xl border border-white/10 bg-[#1d2936] p-3 text-[10px] shadow-xl">
              <b>02 · Assign</b>Matched to the right VA
            </div>
            <div
              class="route-card rc3 absolute bottom-[12%] right-[16%] w-[130px] rounded-xl border border-white/10 bg-[#1d2936] p-3 text-[10px] shadow-xl">
              <b>03 · In progress</b>Updates shared along the way
            </div>
            <div
              class="route-card rc4 absolute right-[1%] top-[2%] w-[130px] rounded-xl border border-white/10 bg-[#1d2936] p-3 text-[10px] shadow-xl">
              <b>04 · Complete</b>Handled, checked, followed up
            </div>
            <div class="absolute bottom-0 right-1 text-[9px] uppercase tracking-[.14em] text-[#8fe0c3]">
              ✓ &nbsp;Handled with care
            </div>
          </div>
        </div>
      </section>
      <!-- Closing scene -->
      <section class="scene final grid place-items-center text-center" aria-label="JC VA Agency closing message">
        <div class="brand-in flex items-center gap-5 max-sm:flex-col">
          <img src="assets/img/JCVA-removebg-preview.png" alt="JC VA Agency logo"
            class="h-[180px] w-[180px] max-h-[35vh] max-w-[45vw] object-contain sm:h-[220px] sm:w-[220px]">
        </div>
        <div
          class="tag-in absolute top-[68%] text-[clamp(16px,2vw,22px)] font-medium tracking-[-.025em] text-slate-200 max-sm:top-[67%]">
          Good people. Great support.
        </div>
        <div class="tag-in absolute top-[78%] text-[10px] uppercase tracking-[.2em] text-slate-400 max-sm:top-[75%]">
          Your day, in good hands.
        </div>
      </section>
    </div>

    <div class="progress absolute bottom-[5%] left-[7%] right-[7%] z-10 h-0.5 bg-white/10">
      <i></i>
    </div>
    <div class="controls absolute bottom-[7.3%] right-[7%] z-20 flex gap-2 max-sm:bottom-6 max-sm:right-[5%]">
      <button id="toggle"
        class="rounded-lg border border-white/15 bg-[#17212b]/90 px-3 py-2 text-[10px] uppercase tracking-wider text-slate-200 transition hover:border-[#8fe0c3] hover:text-[#8fe0c3] focus:outline-none focus:ring-2 focus:ring-[#8fe0c3]">
        Pause</button><button id="restart"
        class="rounded-lg border border-white/15 bg-[#17212b]/90 px-3 py-2 text-[10px] uppercase tracking-wider text-slate-200 transition hover:border-[#8fe0c3] hover:text-[#8fe0c3] focus:outline-none focus:ring-2 focus:ring-[#8fe0c3]">
        Replay
      </button>
    </div>

  </main>

  <!-- ABOUT HERO -->
  <section id="about"
    class="relative isolate overflow-hidden bg-white py-20 sm:py-28 bg-[#f7f8fc] font-sans text-slate-900 antialiased selection:bg-teal-200">
    <div class="pointer-events-none absolute -right-24 -top-28 -z-10 h-96 w-96 rounded-full bg-teal-100/70 blur-3xl">
    </div>
    <div class="mx-auto grid max-w-7xl items-center gap-14 px-6 lg:grid-cols-2 lg:gap-20 lg:px-8">
      <div class="reveal">
        <span
          class="inline-flex items-center gap-2 rounded-full border border-teal-100 bg-teal-50 px-4 py-2 text-xs font-bold uppercase tracking-[.16em] text-teal-800"><span
            class="h-2 w-2 rounded-full bg-teal-500"></span> Your behind-the-scenes advantage</span>
        <h1 class="mt-7 max-w-xl text-5xl font-semibold leading-[1.04] tracking-[-.055em] text-slate-950 sm:text-6xl">
          More room to focus on <span class="text-teal-700">what matters.</span></h1>
        <p class="mt-7 max-w-xl text-lg leading-8 text-slate-600">We pride ourselves on our professionalism,
          dedication, and ability to adapt to each client's needs. From managing emails and scheduling appointments to
          customer service and specialized administrative support, JC VA Agency helps boost productivity and
          efficiency.</p>
        <p class="mt-4 max-w-xl text-base leading-7 text-slate-500">Our skilled, reliable virtual assistants deliver
          exceptional support across a variety of industries.</p>
        <a href="#about_us"
          class="group mt-8 inline-flex items-center gap-3 rounded-full bg-slate-950 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-slate-900/15 transition duration-300 hover:-translate-y-1 hover:bg-teal-700 focus:outline-none focus:ring-4 focus:ring-teal-200">Get
          to know us <span class="transition-transform group-hover:translate-x-1" aria-hidden="true">→</span></a>
      </div>
      <!-- Animated CSS illustration: no image dependency. -->
      <div class="relative mx-auto aspect-square w-full max-w-[540px] [perspective:1000px]"
        aria-label="Illustration of a virtual assistant workspace" role="img">
        <div
          class="glow absolute inset-[8%] rounded-full bg-gradient-to-br from-teal-200 via-cyan-100 to-indigo-100 blur-2xl">
        </div>
        <div
          class="absolute inset-[8%] rounded-[42%] border border-white/80 bg-gradient-to-br from-teal-50 to-indigo-50 shadow-[inset_0_2px_20px_#ffffff,0_30px_80px_#0f766e20]"
          style="transform:rotate(-8deg)"></div>
        <div class="absolute left-[15%] top-[21%] h-3 w-3 rounded-full bg-teal-400 shadow-[0_0_25px_8px_#5eead455]">
        </div>
        <div class="drift absolute right-[16%] top-[31%] h-2 w-2 rounded-full bg-indigo-400"></div>
        <div
          class="float-card absolute left-[12%] top-[22%] w-[68%] rounded-3xl border border-white/90 bg-white/90 p-5 shadow-[0_25px_70px_#19364a20] backdrop-blur sm:p-7"
          style="transform:translateZ(45px)">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
              <div class="grid h-11 w-11 place-items-center rounded-2xl bg-teal-100 text-lg text-teal-800">✦</div>
              <div>
                <div class="text-sm font-bold text-slate-800">Your day, organized</div>
                <div class="mt-1 text-xs text-slate-400">A little more breathing room</div>
              </div>
            </div><span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-bold text-emerald-700">ON
              TRACK</span>
          </div>
          <div class="mt-6 space-y-3">
            <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-3"><span
                class="grid h-8 w-8 place-items-center rounded-lg bg-indigo-100 text-indigo-600">✉</span>
              <div class="flex-1">
                <div class="h-2 w-24 rounded bg-slate-200"></div>
                <div class="mt-2 h-1.5 w-36 max-w-full rounded bg-slate-100"></div>
              </div><span class="text-[10px] text-slate-400">Inbox</span>
            </div>
            <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-3"><span
                class="grid h-8 w-8 place-items-center rounded-lg bg-amber-100 text-amber-700">◷</span>
              <div class="flex-1">
                <div class="h-2 w-28 rounded bg-slate-200"></div>
                <div class="mt-2 h-1.5 w-20 rounded bg-slate-100"></div>
              </div><span class="text-[10px] text-slate-400">Schedule</span>
            </div>
          </div>
          <div class="mt-5 flex items-center gap-2 border-t border-slate-100 pt-4">
            <div class="flex -space-x-2"><span
                class="grid h-7 w-7 place-items-center rounded-full border-2 border-white bg-teal-200 text-[9px] font-bold text-teal-800">VA</span><span
                class="grid h-7 w-7 place-items-center rounded-full border-2 border-white bg-indigo-200 text-[9px] font-bold text-indigo-800">JC</span>
            </div><span class="text-xs text-slate-500">A dependable team, in your corner</span>
          </div>
        </div>
        <div
          class="float-card delay absolute bottom-[15%] right-[8%] w-[48%] rounded-2xl border border-white bg-white/95 p-4 shadow-[0_20px_50px_#19364a22] backdrop-blur sm:p-5"
          style="transform:translateZ(80px)">
          <div class="flex items-center justify-between"><span class="text-xs font-semibold text-slate-500">Focus
              time</span><span class="text-xs font-bold text-teal-700">Protected</span></div>
          <div class="mt-3 flex items-end gap-1.5"><span class="h-5 flex-1 rounded-t bg-teal-100"></span><span
              class="h-8 flex-1 rounded-t bg-teal-200"></span><span
              class="h-6 flex-1 rounded-t bg-teal-300"></span><span
              class="h-11 flex-1 rounded-t bg-teal-500"></span><span
              class="h-9 flex-1 rounded-t bg-teal-300"></span><span
              class="h-14 flex-1 rounded-t bg-teal-600"></span><span class="h-10 flex-1 rounded-t bg-teal-400"></span>
          </div>
          <div class="mt-2 text-[10px] text-slate-400">More time for your next big idea</div>
        </div>
        <div
          class="absolute bottom-[18%] left-[9%] grid h-14 w-14 place-items-center rounded-2xl border border-white bg-white/80 text-2xl shadow-lg shadow-teal-900/10">
          ✧</div>
      </div>
    </div>
  </section>

  <!-- ABOUT US / INTERACTIVE TABS -->
  <section id="about_us" class="relative overflow-hidden py-20 sm:py-28">
    <div class="pointer-events-none absolute -left-32 top-20 h-80 w-80 rounded-full bg-indigo-100/70 blur-3xl"></div>
    <div class="relative mx-auto max-w-7xl px-6 lg:px-8">
      <div class="mx-auto max-w-2xl text-center"><span
          class="text-xs font-bold uppercase tracking-[.18em] text-teal-700">The people behind the progress</span>
        <h2 class="mt-4 text-4xl font-semibold tracking-[-.05em] text-white sm:text-5xl">Enabling your growth
          <span class="text-teal-700">with our professionals.</span>
        </h2>
        <p class="mt-5 text-base leading-7 text-slate-500">Thoughtful support, built around the way your business
          works.</p>
      </div>
      <div class="mt-14 grid gap-8 lg:grid-cols-[280px_1fr] lg:gap-12">
        <div class="flex gap-2 overflow-x-auto pb-2 lg:flex-col lg:overflow-visible" role="tablist"
          aria-label="Learn about JC VA Agency">
          <button id="tab-why"
            class="about-tab group flex min-w-max items-center gap-3 rounded-2xl border border-teal-700 bg-teal-700 px-5 py-4 text-left text-sm font-semibold text-white shadow-lg shadow-teal-900/15 transition hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-teal-200 lg:w-full"
            role="tab" aria-selected="true" aria-controls="panel-why" tabindex="0"><span
              class="grid h-9 w-9 place-items-center rounded-xl bg-white/15">✦</span>Why choose us?<span
              class="ml-auto hidden text-lg lg:inline">→</span></button>
          <button id="tab-mission"
            class="about-tab group flex min-w-max items-center gap-3 rounded-2xl border border-slate-200 bg-white/70 px-5 py-4 text-left text-sm font-semibold text-slate-600 transition hover:-translate-y-0.5 hover:border-teal-200 hover:text-teal-800 focus:outline-none focus:ring-4 focus:ring-teal-200 lg:w-full"
            role="tab" aria-selected="false" aria-controls="panel-mission" tabindex="-1"><span
              class="grid h-9 w-9 place-items-center rounded-xl bg-amber-100 text-amber-700">↗</span>Our mission<span
              class="ml-auto hidden text-lg lg:inline">→</span></button>
          <button id="tab-vision"
            class="about-tab group flex min-w-max items-center gap-3 rounded-2xl border border-slate-200 bg-white/70 px-5 py-4 text-left text-sm font-semibold text-slate-600 transition hover:-translate-y-0.5 hover:border-teal-200 hover:text-teal-800 focus:outline-none focus:ring-4 focus:ring-teal-200 lg:w-full"
            role="tab" aria-selected="false" aria-controls="panel-vision" tabindex="-1"><span
              class="grid h-9 w-9 place-items-center rounded-xl bg-indigo-100 text-indigo-700">◎</span>Our vision<span
              class="ml-auto hidden text-lg lg:inline">→</span></button>
        </div>
        <div
          class="min-h-[430px] rounded-[28px] border border-white bg-white/80 p-6 shadow-[0_25px_70px_#192b4510] backdrop-blur sm:p-10"
          id="about-panels">
          <div id="panel-why" class="tab-panel" role="tabpanel" aria-labelledby="tab-why">
            <div class="flex flex-wrap items-end justify-between gap-4">
              <div><span class="text-xs font-bold uppercase tracking-[.16em] text-teal-700">The JC difference</span>
                <h3 class="mt-2 text-3xl font-semibold tracking-[-.04em] text-slate-950">Why work with our agency?
                </h3>
              </div><span class="rounded-full bg-teal-50 px-3 py-1.5 text-xs font-semibold text-teal-800">Support that
                scales with you</span>
            </div>
            <div class="mt-8 grid gap-3 sm:grid-cols-2">
              <article
                class="reason rounded-2xl border border-slate-100 bg-slate-50/80 p-5 transition duration-300 hover:-translate-y-1 hover:border-teal-200 hover:bg-white hover:shadow-xl hover:shadow-teal-900/5">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-teal-100 text-lg text-teal-800">✓</span>
                <h4 class="mt-4 font-bold text-teal-700">Pre-trained &amp; skilled VAs</h4>
                <p class="mt-2 text-sm leading-6 text-slate-500">Professionals equipped to deliver results from day
                  one.</p>
              </article>
              <article
                class="reason rounded-2xl border border-slate-100 bg-slate-50/80 p-5 transition duration-300 hover:-translate-y-1 hover:border-teal-200 hover:bg-white hover:shadow-xl hover:shadow-teal-900/5">
                <span
                  class="grid h-10 w-10 place-items-center rounded-xl bg-indigo-100 text-lg text-indigo-700">↻</span>
                <h4 class="mt-4 font-bold text-indigo-700">Replacement guarantee</h4>
                <p class="mt-2 text-sm leading-6 text-slate-500">Seamless continuity with zero downtime risks.</p>
              </article>
              <article
                class="reason rounded-2xl border border-slate-100 bg-slate-50/80 p-5 transition duration-300 hover:-translate-y-1 hover:border-teal-200 hover:bg-white hover:shadow-xl hover:shadow-teal-900/5">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-amber-100 text-lg text-amber-700">✳</span>
                <h4 class="mt-4 font-bold text-amber-700">Hassle-free payroll &amp; HR</h4>
                <p class="mt-2 text-sm leading-6 text-slate-500">We handle compliance, admin, and payouts stress-free.
                </p>
              </article>
              <article
                class="reason rounded-2xl border border-slate-100 bg-slate-50/80 p-5 transition duration-300 hover:-translate-y-1 hover:border-teal-200 hover:bg-white hover:shadow-xl hover:shadow-teal-900/5">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-sky-100 text-lg text-sky-700">↗</span>
                <h4 class="mt-4 font-bold text-sky-700">Scalable solutions</h4>
                <p class="mt-2 text-sm leading-6 text-slate-500">Flexible support that grows with your business needs.
                </p>
              </article>
              <article
                class="reason rounded-2xl border border-slate-100 bg-slate-50/80 p-5 transition duration-300 hover:-translate-y-1 hover:border-teal-200 hover:bg-white hover:shadow-xl hover:shadow-teal-900/5">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-rose-100 text-lg text-rose-700">◇</span>
                <h4 class="mt-4 font-bold text-rose-700">Compliance minded</h4>
                <p class="mt-2 text-sm leading-6 text-slate-500">Aligned with legal, data security, and industry
                  standards.</p>
              </article>
              <article
                class="reason rounded-2xl border border-slate-100 bg-slate-50/80 p-5 transition duration-300 hover:-translate-y-1 hover:border-teal-200 hover:bg-white hover:shadow-xl hover:shadow-teal-900/5">
                <span
                  class="grid h-10 w-10 place-items-center rounded-xl bg-violet-100 text-lg text-violet-700">$</span>
                <h4 class="mt-4 font-bold text-violet-700">Cost efficient</h4>
                <p class="mt-2 text-sm leading-6 text-slate-500">High-quality support without the overhead expenses.
                </p>
              </article>
            </div>
          </div>
          <div id="panel-mission" class="tab-panel" role="tabpanel" aria-labelledby="tab-mission" hidden><span
              class="text-xs font-bold uppercase tracking-[.16em] text-amber-700">What drives us</span>
            <h3 class="mt-3 text-3xl font-semibold tracking-[-.04em] text-slate-950">Our mission</h3>
            <p class="mt-5 max-w-2xl text-lg leading-8 text-slate-600">Our mission is to empower businesses by
              providing reliable, skilled, and dedicated virtual assistants who help streamline operations, enhance
              productivity, and elevate customer experiences.</p>
            <p class="mt-4 max-w-2xl leading-7 text-slate-500">We are committed to fostering long-term partnerships
              with our clients by offering tailored, cost-effective solutions that meet their unique needs and
              objectives.</p>
            <p class="mt-4 max-w-2xl leading-7 text-slate-500">Our goal is to help businesses thrive in an
              increasingly digital world, allowing our clients to focus on what matters most: growth and success.</p>
            <div
              class="mt-8 inline-flex items-center gap-3 rounded-2xl bg-amber-50 px-5 py-4 text-sm font-semibold text-amber-900">
              <span class="text-xl">↗</span>Reliable people. Meaningful progress.
            </div>
          </div>
          <div id="panel-vision" class="tab-panel" role="tabpanel" aria-labelledby="tab-vision" hidden><span
              class="text-xs font-bold uppercase tracking-[.16em] text-indigo-700">Where we are headed</span>
            <h3 class="mt-3 text-3xl font-semibold tracking-[-.04em] text-slate-950">Our vision</h3>
            <p class="mt-5 max-w-2xl text-lg leading-8 text-slate-600">Our vision is to be the leading provider of
              virtual assistant services, known for our commitment to excellence, integrity, and innovation.</p>
            <p class="mt-4 max-w-2xl leading-7 text-slate-500">We aim to transform the way businesses operate by
              delivering exceptional support that drives efficiency, productivity, and success.</p>
            <p class="mt-4 max-w-2xl leading-7 text-slate-500">We envision a world where businesses of all sizes have
              the resources and support they need to flourish, and where our virtual assistants are recognized as
              essential partners in their clients’ growth journey.</p>
            <div
              class="mt-8 inline-flex items-center gap-3 rounded-2xl bg-indigo-50 px-5 py-4 text-sm font-semibold text-indigo-900">
              <span class="text-xl">◎</span>Every business has room to flourish.
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Our Team -->
  <section id="team" class="relative isolate overflow-hidden bg-[#edf7f5]">
    <div
      class="pointer-events-none absolute inset-0 -z-10 bg-[radial-gradient(ellipse_at_75%_40%,#d8eeeb_0%,transparent_47%),linear-gradient(115deg,#f7fbfa_0%,#edf7f5_55%,#e4f1ef_100%)]">
    </div>
    <div class="mx-auto max-w-7xl px-6 pb-8 pt-10 sm:px-10 sm:pt-14 lg:px-12">
      <h2
        class="mb-8 text-center text-4xl font-semibold tracking-[-.04em] text-teal-800 sm:mb-10 sm:text-5xl lg:text-6xl">
        Meet Our Team</h2>

      <div class="grid min-h-[510px] items-center gap-4 lg:grid-cols-[.92fr_1.08fr] lg:gap-8">
        <div class="profile-copy relative z-10 py-8 lg:py-12" id="profile-copy" aria-live="polite">
          <p id="profile-kicker" class="text-[10px] font-bold uppercase tracking-[.2em] text-teal-800">Leadership · JC
            VA Agency</p>
          <h1 id="profile-name"
            class="mt-4 max-w-xl text-4xl font-light leading-[1.05] tracking-[-.055em] text-slate-950 sm:text-5xl lg:text-6xl">
            Christian Generao</h1>
          <p id="profile-role" class="mt-3 text-base font-medium text-slate-600 sm:text-lg">President / CEO</p>
          <div class="mt-6 h-px w-16 bg-teal-700/60"></div>
          <p id="profile-bio" class="mt-6 max-w-lg text-sm leading-7 text-slate-600 sm:text-[15px]">The highest-ranking
            executive within the organization and is responsible for providing strategic leadership, vision, and
            direction.</p>
          <div id="profile-social" class="mt-7 flex gap-2"></div>
          <div class="mt-10 flex items-center gap-3"><button id="prev-member"
              class="grid h-10 w-10 place-items-center rounded-full border border-slate-400/70 text-lg text-slate-700 transition hover:border-teal-700 hover:bg-teal-800 hover:text-white focus:outline-none focus:ring-4 focus:ring-teal-200"
              aria-label="Previous team member">←</button><button id="next-member"
              class="grid h-10 w-10 place-items-center rounded-full border border-slate-400/70 text-lg text-slate-700 transition hover:border-teal-700 hover:bg-teal-800 hover:text-white focus:outline-none focus:ring-4 focus:ring-teal-200"
              aria-label="Next team member">→</button><span id="profile-count"
              class="ml-2 text-[10px] font-semibold tracking-[.16em] text-slate-500">01 <span
                class="text-slate-300">/</span> 04</span></div>
        </div>
        <div class="relative flex h-[340px] items-end justify-center overflow-hidden sm:h-[440px] lg:h-[540px]">
          <div
            class="portrait-glow absolute bottom-0 h-[75%] w-[78%] rounded-t-[48%] bg-gradient-to-br from-[#d7eee9] via-[#c4e4dd] to-[#e9f1eb]">
          </div>
          <div
            class="absolute bottom-[9%] h-px w-[88%] bg-gradient-to-r from-transparent via-teal-900/15 to-transparent">
          </div><img id="profile-image" src="assets/img/team/ceo-nobg.png" alt="Christian Generao, President and CEO"
            class="relative z-[1] h-full max-h-[530px] max-w-full object-contain object-bottom drop-shadow-[0_18px_26px_#193d3520] transition-opacity duration-300">
          <div id="profile-initials"
            class="relative z-[1] mb-8 hidden h-64 w-64 place-items-center rounded-full border border-white/70 bg-gradient-to-br from-teal-100 to-indigo-100 text-6xl font-light tracking-[-.08em] text-teal-800 shadow-[0_25px_65px_#245b4b20]">
          </div>
          <div
            class="absolute bottom-5 right-3 z-[2] hidden rounded-full border border-white/80 bg-white/65 px-3 py-2 text-[9px] font-semibold uppercase tracking-[.12em] text-slate-500 backdrop-blur sm:block">
            Meet the people behind your progress</div>
        </div>
      </div>

    </div>
    <div class="border-t border-white/70 bg-white/45 backdrop-blur-md">
      <div class="mx-auto flex max-w-7xl items-center gap-3 px-6 py-4 sm:px-10 lg:px-12">
        <p class="shrink-0 pr-3 text-[9px] font-bold uppercase tracking-[.16em] text-slate-600">Our team
        </p>
        <div id="member-strip" class="member-strip flex min-w-0 flex-1 gap-2 overflow-x-auto pb-1" role="tablist"
          aria-label="Select a team member"></div>
      </div>
    </div>
  </section>

  <!-- Our Values -->
  <section id="values"
    class="relative isolate overflow-hidden py-20 sm:py-28 min-h-screen bg-[#f5f7f7] font-sans text-slate-900 antialiased selection:bg-teal-200">
    <div
      class="pointer-events-none absolute -left-40 top-0 -z-10 h-[28rem] w-[28rem] rounded-full bg-teal-100/70 blur-3xl">
    </div>
    <div
      class="pointer-events-none absolute -right-40 bottom-0 -z-10 h-[28rem] w-[28rem] rounded-full bg-indigo-100/70 blur-3xl">
    </div>
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
      <header class="mx-auto max-w-2xl text-center">
        <span
          class="inline-flex items-center gap-2 rounded-full border border-teal-100 bg-white/70 px-4 py-2 text-[11px] font-bold uppercase tracking-[.18em] text-teal-800 shadow-sm"><span
            class="h-2 w-2 rounded-full bg-teal-500 shadow-[0_0_0_4px_#14b8a620]"></span> The way we work</span>
        <h1 class="mt-5 text-4xl font-semibold tracking-[-.055em] text-slate-950 sm:text-5xl">Our <span
            class="text-teal-700">values</span></h1>
        <p class="mt-3 text-base text-slate-500 sm:text-lg">What we value most</p>
        <div class="mx-auto mt-6 h-1 w-14 rounded-full bg-gradient-to-r from-teal-400 to-indigo-400"></div>
      </header>

      <div class="mt-14 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <!-- Card 1 -->
        <article
          class="value-card group relative min-h-[390px] overflow-hidden rounded-[28px] border border-white bg-white/80 p-6 shadow-[0_18px_60px_#1f3b4d0c] backdrop-blur transition-[transform,box-shadow,border-color] duration-300 hover:border-teal-200 hover:shadow-[0_28px_70px_#0f766e20] sm:p-7"
          data-tone="teal">
          <div
            class="absolute right-5 top-5 text-[11px] font-bold tracking-[.16em] text-slate-300 transition-colors group-hover:text-teal-600">
            01 <span class="text-slate-200">/ 04</span></div>
          <div class="art relative mx-auto mb-7 mt-4 grid h-40 w-40 place-items-center" aria-hidden="true">
            <div
              class="absolute inset-2 rounded-[34%] bg-gradient-to-br from-teal-100 to-cyan-50 shadow-[inset_0_2px_10px_#fff,0_15px_35px_#0f766e18]"
              style="transform:rotate(-8deg)"></div>
            <div class="orbit absolute inset-0 rounded-full border border-dashed border-teal-300/80"></div><span
              class="absolute right-2 top-6 h-3 w-3 rounded-full bg-teal-400 shadow-[0_0_0_6px_#2dd4bf20]"></span>
            <div
              class="bob relative grid h-[76px] w-[76px] place-items-center rounded-[25px] bg-white text-teal-700 shadow-[0_14px_30px_#0f766e24,inset_0_1px_#fff]">
              <svg viewBox="0 0 48 48" class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="2.2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M10 35h28M13 30l8-9 6 5 9-13" />
                <path d="M29 13h7v7" />
                <circle cx="13" cy="30" r="2" fill="currentColor" stroke="none" />
                <circle cx="21" cy="21" r="2" fill="currentColor" stroke="none" />
              </svg>
            </div>
            <span
              class="absolute bottom-2 left-3 rounded-full border border-white bg-white/90 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-teal-800 shadow-sm">Flow
              state</span>
          </div>
          <div class="copy-reveal">
            <h2 class="text-2xl font-semibold tracking-[-.04em] text-slate-900">Efficiency</h2>
            <p class="mt-3 text-sm leading-6 text-slate-500">We streamline operations to ensure every task is completed
              with speed and precision.</p>
          </div>
          <div
            class="absolute bottom-0 left-0 h-1 w-full origin-left scale-x-0 bg-gradient-to-r from-teal-400 to-cyan-300 transition-transform duration-500 group-hover:scale-x-100">
          </div>
        </article>
        <!-- Card 2 -->
        <article
          class="value-card group relative min-h-[390px] overflow-hidden rounded-[28px] border border-white bg-white/80 p-6 shadow-[0_18px_60px_#1f3b4d0c] backdrop-blur transition-[transform,box-shadow,border-color] duration-300 hover:border-indigo-200 hover:shadow-[0_28px_70px_#4f46e520] sm:p-7"
          data-tone="indigo">
          <div
            class="absolute right-5 top-5 text-[11px] font-bold tracking-[.16em] text-slate-300 transition-colors group-hover:text-indigo-600">
            02 <span class="text-slate-200">/ 04</span></div>
          <div class="art relative mx-auto mb-7 mt-4 grid h-40 w-40 place-items-center" aria-hidden="true">
            <div
              class="absolute inset-2 rounded-[34%] bg-gradient-to-br from-indigo-100 to-sky-50 shadow-[inset_0_2px_10px_#fff,0_15px_35px_#4f46e518]"
              style="transform:rotate(8deg)"></div>
            <div class="orbit absolute inset-0 rounded-full border border-dashed border-indigo-300/80"
              style="animation-direction:reverse"></div><span
              class="absolute left-2 top-8 h-3 w-3 rounded-full bg-indigo-400 shadow-[0_0_0_6px_#818cf820]"></span>
            <div
              class="bob-delay relative grid h-[76px] w-[76px] place-items-center rounded-[25px] bg-white text-indigo-700 shadow-[0_14px_30px_#4f46e524,inset_0_1px_#fff]">
              <svg viewBox="0 0 48 48" class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="2.2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M24 7l14 6v10c0 9-6 15-14 18-8-3-14-9-14-18V13l14-6z" />
                <path d="m17 24 5 5 10-11" />
              </svg>
            </div>
            <span
              class="absolute bottom-2 right-1 rounded-full border border-white bg-white/90 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-indigo-800 shadow-sm">Always
              in your corner</span>
          </div>
          <div class="copy-reveal">
            <h2 class="text-2xl font-semibold tracking-[-.04em] text-slate-900">Reliability</h2>
            <p class="mt-3 text-sm leading-6 text-slate-500">Our virtual assistants are trained to be dependable,
              ensuring that tasks are always handled.</p>
          </div>
          <div
            class="absolute bottom-0 left-0 h-1 w-full origin-left scale-x-0 bg-gradient-to-r from-indigo-400 to-sky-300 transition-transform duration-500 group-hover:scale-x-100">
          </div>
        </article>
        <!-- Card 3 -->
        <article
          class="value-card group relative min-h-[390px] overflow-hidden rounded-[28px] border border-white bg-white/80 p-6 shadow-[0_18px_60px_#1f3b4d0c] backdrop-blur transition-[transform,box-shadow,border-color] duration-300 hover:border-amber-200 hover:shadow-[0_28px_70px_#d9770620] sm:p-7"
          data-tone="amber">
          <div
            class="absolute right-5 top-5 text-[11px] font-bold tracking-[.16em] text-slate-300 transition-colors group-hover:text-amber-600">
            03 <span class="text-slate-200">/ 04</span></div>
          <div class="art relative mx-auto mb-7 mt-4 grid h-40 w-40 place-items-center" aria-hidden="true">
            <div
              class="absolute inset-2 rounded-[34%] bg-gradient-to-br from-amber-100 to-rose-50 shadow-[inset_0_2px_10px_#fff,0_15px_35px_#d9770618]"
              style="transform:rotate(-8deg)"></div>
            <div class="orbit absolute inset-0 rounded-full border border-dashed border-amber-300/80"></div><span
              class="absolute right-3 top-5 h-3 w-3 rounded-full bg-amber-400 shadow-[0_0_0_6px_#fbbf2420]"></span>
            <div
              class="bob relative grid h-[76px] w-[76px] place-items-center rounded-[25px] bg-white text-amber-700 shadow-[0_14px_30px_#d9770624,inset_0_1px_#fff]">
              <svg viewBox="0 0 48 48" class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="2.2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 17h19a7 7 0 0 1 0 14H13" />
                <path d="m18 10-8 7 8 7M39 31H20a7 7 0 0 1 0-14h15" />
                <path d="m30 38 8-7-8-7" />
              </svg>
            </div>
            <span
              class="absolute bottom-2 left-0 rounded-full border border-white bg-white/90 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-amber-800 shadow-sm">Made
              to fit</span>
          </div>
          <div class="copy-reveal">
            <h2 class="text-2xl font-semibold tracking-[-.04em] text-slate-900">Flexibility</h2>
            <p class="mt-3 text-sm leading-6 text-slate-500">We provide customized solutions that are scalable and
              adaptable to your needs.</p>
          </div>
          <div
            class="absolute bottom-0 left-0 h-1 w-full origin-left scale-x-0 bg-gradient-to-r from-amber-400 to-rose-300 transition-transform duration-500 group-hover:scale-x-100">
          </div>
        </article>
        <!-- Card 4 -->
        <article
          class="value-card group relative min-h-[390px] overflow-hidden rounded-[28px] border border-white bg-white/80 p-6 shadow-[0_18px_60px_#1f3b4d0c] backdrop-blur transition-[transform,box-shadow,border-color] duration-300 hover:border-rose-200 hover:shadow-[0_28px_70px_#e11d4820] sm:p-7"
          data-tone="rose">
          <div
            class="absolute right-5 top-5 text-[11px] font-bold tracking-[.16em] text-slate-300 transition-colors group-hover:text-rose-600">
            04 <span class="text-slate-200">/ 04</span></div>
          <div class="art relative mx-auto mb-7 mt-4 grid h-40 w-40 place-items-center" aria-hidden="true">
            <div
              class="absolute inset-2 rounded-[34%] bg-gradient-to-br from-rose-100 to-fuchsia-50 shadow-[inset_0_2px_10px_#fff,0_15px_35px_#e11d4818]"
              style="transform:rotate(8deg)"></div>
            <div class="orbit absolute inset-0 rounded-full border border-dashed border-rose-300/80"></div><span
              class="absolute left-3 top-5 h-3 w-3 rounded-full bg-rose-400 shadow-[0_0_0_6px_#fb718520]"></span>
            <div
              class="bob-delay relative grid h-[76px] w-[76px] place-items-center rounded-[25px] bg-white text-rose-700 shadow-[0_14px_30px_#e11d4824,inset_0_1px_#fff]">
              <svg viewBox="0 0 48 48" class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="2.2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M24 39S8 30 8 18a9 9 0 0 1 16-6 9 9 0 0 1 16 6c0 12-16 21-16 21z" />
                <path d="M16 24h5l3-6 4 12 3-6h3" />
              </svg>
            </div>
            <span
              class="absolute bottom-2 right-0 rounded-full border border-white bg-white/90 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-rose-800 shadow-sm">With
              you all the way</span>
          </div>
          <div class="copy-reveal">
            <h2 class="text-2xl font-semibold tracking-[-.04em] text-slate-900">Commitment</h2>
            <p class="mt-3 text-sm leading-6 text-slate-500">We are dedicated to supporting you, so you can concentrate
              on your business growth.</p>
          </div>
          <div
            class="absolute bottom-0 left-0 h-1 w-full origin-left scale-x-0 bg-gradient-to-r from-rose-400 to-fuchsia-300 transition-transform duration-500 group-hover:scale-x-100">
          </div>
        </article>
      </div>

    </div>
  </section>
  <!-- Services -->

  <section id="services"
    class="relative isolate overflow-hidden py-20 sm:py-28 bg-[#10151d] font-sans text-slate-900 antialiased selection:bg-teal-200"
    style="background:radial-gradient(ellipse at 12% 10%, #173d39 0%, transparent 42%),radial-gradient(ellipse at 90% 86%, #292b52 0%, transparent 42%),linear-gradient(130deg, #111b25 0%, #10151d 55%, #121a25 100%)">
    <div
      class="pointer-events-none absolute -left-40 top-24 -z-10 h-[28rem] w-[28rem] rounded-full bg-teal-400/15 blur-3xl">
    </div>
    <div
      class="pointer-events-none absolute -right-40 bottom-0 -z-10 h-[28rem] w-[28rem] rounded-full bg-indigo-400/15 blur-3xl">
    </div>
    <div class="mx-auto max-w-7xl px-6 lg:px-8">
      <header class="mx-auto max-w-2xl text-center"><span
          class="inline-flex items-center gap-2 rounded-full border border-teal-100 bg-white/80 px-4 py-2 text-[11px] font-bold uppercase tracking-[.18em] text-teal-800 shadow-sm"><span
            class="h-2 w-2 rounded-full bg-teal-500 shadow-[0_0_0_4px_#14b8a620]"></span> Thoughtful support, tailored
          to you</span>
        <h1 class="mt-5 text-4xl font-semibold tracking-[-.055em] text-white sm:text-5xl">Our <span
            class="text-teal-700">services</span></h1>
        <p class="mt-4 text-base leading-7 text-slate-300 sm:text-lg">Flexible help for the work that keeps your
          business moving.</p>
      </header>
      <div class="mt-10 flex flex-wrap justify-center gap-2" role="group" aria-label="Filter services">
        <button
          class="filter-btn rounded-full border border-teal-700 bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-teal-900/10 transition hover:-translate-y-0.5 focus:outline-none focus:ring-4 focus:ring-teal-200"
          data-filter="all" aria-pressed="true">All services <span class="ml-1 opacity-70">08</span></button>
        <button
          class="filter-btn rounded-full border border-slate-200 bg-white/80 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:-translate-y-0.5 hover:border-teal-300 hover:text-teal-800 focus:outline-none focus:ring-4 focus:ring-teal-200"
          data-filter="operations" aria-pressed="false">Operations</button>
        <button
          class="filter-btn rounded-full border border-slate-200 bg-white/80 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:-translate-y-0.5 hover:border-teal-300 hover:text-teal-800 focus:outline-none focus:ring-4 focus:ring-teal-200"
          data-filter="customer" aria-pressed="false">Customer care</button>
        <button
          class="filter-btn rounded-full border border-slate-200 bg-white/80 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:-translate-y-0.5 hover:border-teal-300 hover:text-teal-800 focus:outline-none focus:ring-4 focus:ring-teal-200"
          data-filter="marketing" aria-pressed="false">Marketing</button>
        <button
          class="filter-btn rounded-full border border-slate-200 bg-white/80 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:-translate-y-0.5 hover:border-teal-300 hover:text-teal-800 focus:outline-none focus:ring-4 focus:ring-teal-200"
          data-filter="personal" aria-pressed="false">Personal</button>
        <button
          class="filter-btn rounded-full border border-slate-200 bg-white/80 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:-translate-y-0.5 hover:border-teal-300 hover:text-teal-800 focus:outline-none focus:ring-4 focus:ring-teal-200"
          data-filter="real-estate" aria-pressed="false">Real estate</button>
      </div>
      <p id="filter-status" class="sr-only" aria-live="polite"></p>
      <div id="service-grid" class="mt-8 grid gap-5 sm:grid-cols-2 xl:grid-cols-4"></div>
      <div class="mt-10 text-center"><a href="#contact"
          class="group inline-flex items-center gap-3 rounded-full bg-teal-700 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-slate-900/10 transition hover:-translate-y-1 hover:bg-teal-600 focus:outline-none focus:ring-4 focus:ring-teal-200">Let’s
          talk about what you need <span class="transition-transform group-hover:translate-x-1"
            aria-hidden="true">→</span></a></div>
    </div>
  </section>

  <!-- Our Partners -->
  <main class="mx-auto max-w-6xl px-5 py-[70px] text-center sm:px-[26px] sm:py-[92px]">
    <div class="text-[11px] font-bold uppercase tracking-[.19em] text-violet-300 before:mr-[9px] before:content-['✦']">
      Our partners</div>
    <h1 class="mb-3 mt-[18px] text-[clamp(36px,6vw,62px)] font-bold leading-none tracking-[-.06em]">Better, together.
    </h1>
    <p class="mx-auto max-w-[520px] text-base leading-[1.7] text-slate-400">We team up with people who make ambitious
      ideas happen. Move your pointer over a card to explore its depth.</p>
    <section class="mt-[60px] [perspective:1200px]" aria-label="Partner logos">
      <div class="grid grid-cols-1 gap-[14px] min-[431px]:grid-cols-2 min-[701px]:grid-cols-3 min-[701px]:gap-5">
        <!-- Replace sample letter marks and names with partner logo images or SVGs. -->
        <article
          class="partner-card relative isolate flex min-h-[115px] items-center justify-start gap-3 overflow-hidden rounded-[22px] border border-white/10 bg-gradient-to-br from-white/[.06] to-white/[.015] px-7 py-6 shadow-[0_24px_50px_#0005,inset_0_1px_#ffffff13] transition-[transform,border-color,box-shadow] duration-300 ease-out hover:border-white/30 hover:shadow-[0_30px_70px_#0007,0_0_35px_#9b8cff40,inset_0_1px_#ffffff24] min-[431px]:min-h-[150px] min-[431px]:justify-start min-[431px]:gap-3 min-[431px]:px-[18px] min-[701px]:min-h-[180px] min-[701px]:gap-[17px] min-[701px]:px-6">
          <span
            class="partner-mark relative z-[1] grid h-[54px] w-[54px] flex-none place-items-center rounded-[17px] text-[22px] font-black tracking-[-.06em] shadow-[0_12px_22px_#0005,inset_0_1px_#ffffff25,inset_0_-7px_12px_#0003] min-[701px]:h-16 min-[701px]:w-16 min-[701px]:rounded-[20px]">T</span>
          <span class="partner-copy relative z-[1] text-left"><span
              class="block text-[17px] font-extrabold tracking-[-.03em]">TOMO</span><span
              class="mt-1.5 block text-[10px] uppercase tracking-[.14em] text-slate-400">Become who you're meant to
              be.</span></span>
        </article>
        <article
          class="partner-card relative isolate flex min-h-[115px] items-center justify-start gap-3 overflow-hidden rounded-[22px] border border-white/10 bg-gradient-to-br from-white/[.06] to-white/[.015] px-7 py-6 shadow-[0_24px_50px_#0005,inset_0_1px_#ffffff13] transition-[transform,border-color,box-shadow] duration-300 ease-out hover:border-white/30 hover:shadow-[0_30px_70px_#0007,0_0_35px_#05a9f0,inset_0_1px_#ffffff24] min-[431px]:min-h-[150px] min-[431px]:justify-start min-[431px]:gap-3 min-[431px]:px-[18px] min-[701px]:min-h-[180px] min-[701px]:gap-[17px] min-[701px]:px-6">
          <span
            class="partner-mark relative z-[1] grid h-[54px] w-[54px] flex-none place-items-center rounded-[17px] text-[22px] font-black tracking-[-.06em] shadow-[0_12px_22px_#0005,inset_0_1px_#ffffff25,inset_0_-7px_12px_#0003] min-[701px]:h-16 min-[701px]:w-16 min-[701px]:rounded-[20px]">R</span><span
            class="partner-copy relative z-[1] text-left"><span
              class="block text-[17px] font-extrabold tracking-[-.03em]">Ryyse</span></span>
        </article>
        <article
          class="partner-card relative isolate flex min-h-[115px] items-center justify-start gap-3 overflow-hidden rounded-[22px] border border-white/10 bg-gradient-to-br from-white/[.06] to-white/[.015] px-7 py-6 shadow-[0_24px_50px_#0005,inset_0_1px_#ffffff13] transition-[transform,border-color,box-shadow] duration-300 ease-out hover:border-white/30 hover:shadow-[0_30px_70px_#0007,0_0_35px_#ffab7340,inset_0_1px_#ffffff24] min-[431px]:min-h-[150px] min-[431px]:justify-start min-[431px]:gap-3 min-[431px]:px-[18px] min-[701px]:min-h-[180px] min-[701px]:gap-[17px] min-[701px]:px-6">
          <span
            class="partner-mark relative z-[1] grid h-[54px] w-[54px] flex-none place-items-center rounded-[17px] text-[22px] font-black tracking-[-.06em] shadow-[0_12px_22px_#0005,inset_0_1px_#ffffff25,inset_0_-7px_12px_#0003] min-[701px]:h-16 min-[701px]:w-16 min-[701px]:rounded-[20px]">S</span><span
            class="partner-copy relative z-[1] text-left"><span
              class="block text-[17px] font-extrabold tracking-[-.03em]">Simple Power</span></span>
        </article>
        <article
          class="partner-card relative isolate flex min-h-[115px] items-center justify-start gap-3 overflow-hidden rounded-[22px] border border-white/10 bg-gradient-to-br from-white/[.06] to-white/[.015] px-7 py-6 shadow-[0_24px_50px_#0005,inset_0_1px_#ffffff13] transition-[transform,border-color,box-shadow] duration-300 ease-out hover:border-white/30 hover:shadow-[0_30px_70px_#0007,0_0_35px_#7db0ff40,inset_0_1px_#ffffff24] min-[431px]:min-h-[150px] min-[431px]:justify-start min-[431px]:gap-3 min-[431px]:px-[18px] min-[701px]:min-h-[180px] min-[701px]:gap-[17px] min-[701px]:px-6">
          <span
            class="partner-mark relative z-[1] grid h-[54px] w-[54px] flex-none place-items-center rounded-[17px] text-[22px] font-black tracking-[-.06em] shadow-[0_12px_22px_#0005,inset_0_1px_#ffffff25,inset_0_-7px_12px_#0003] min-[701px]:h-16 min-[701px]:w-16 min-[701px]:rounded-[20px]">S</span><span
            class="partner-copy relative z-[1] text-left"><span
              class="block text-[17px] font-extrabold tracking-[-.03em]">Shoonu</span></span>
        </article>
        <article
          class="partner-card relative isolate flex min-h-[115px] items-center justify-start gap-3 overflow-hidden rounded-[22px] border border-white/10 bg-gradient-to-br from-white/[.06] to-white/[.015] px-7 py-6 shadow-[0_24px_50px_#0005,inset_0_1px_#ffffff13] transition-[transform,border-color,box-shadow] duration-300 ease-out hover:border-white/30 hover:shadow-[0_30px_70px_#0007,0_0_35px_#ff81b440,inset_0_1px_#ffffff24] min-[431px]:min-h-[150px] min-[431px]:justify-start min-[431px]:gap-3 min-[431px]:px-[18px] min-[701px]:min-h-[180px] min-[701px]:gap-[17px] min-[701px]:px-6">
          <span
            class="partner-mark relative z-[1] grid h-[54px] w-[54px] flex-none place-items-center rounded-[17px] text-[22px] font-black tracking-[-.06em] shadow-[0_12px_22px_#0005,inset_0_1px_#ffffff25,inset_0_-7px_12px_#0003] min-[701px]:h-16 min-[701px]:w-16 min-[701px]:rounded-[20px]">B</span><span
            class="partner-copy relative z-[1] text-left"><span
              class="block text-[17px] font-extrabold tracking-[-.03em]">BrightPath</span><span
              class="mt-1.5 block text-[10px] uppercase tracking-[.14em] text-slate-400">AI</span></span>
        </article>
        <article
          class="partner-card relative isolate flex min-h-[115px] items-center justify-start gap-3 overflow-hidden rounded-[22px] border border-white/10 bg-gradient-to-br from-white/[.06] to-white/[.015] px-7 py-6 shadow-[0_24px_50px_#0005,inset_0_1px_#ffffff13] transition-[transform,border-color,box-shadow] duration-300 ease-out hover:border-white/30 hover:shadow-[0_30px_70px_#0007,0_0_35px_#c7ea7540,inset_0_1px_#ffffff24] min-[431px]:min-h-[150px] min-[431px]:justify-start min-[431px]:gap-3 min-[431px]:px-[18px] min-[701px]:min-h-[180px] min-[701px]:gap-[17px] min-[701px]:px-6">
          <span
            class="partner-mark relative z-[1] grid h-[54px] w-[54px] flex-none place-items-center rounded-[17px] text-[22px] font-black tracking-[-.06em] shadow-[0_12px_22px_#0005,inset_0_1px_#ffffff25,inset_0_-7px_12px_#0003] min-[701px]:h-16 min-[701px]:w-16 min-[701px]:rounded-[20px]">A</span><span
            class="partner-copy relative z-[1] text-left"><span
              class="block text-[17px] font-extrabold tracking-[-.03em]">Amstadd</span><span
              class="mt-1.5 block text-[10px] uppercase tracking-[.14em] text-slate-400">Strategy, Transformation,
              Delivery</span></span>
        </article>
        <article
          class="partner-card relative isolate flex min-h-[115px] items-center justify-start gap-3 overflow-hidden rounded-[22px] border border-white/10 bg-gradient-to-br from-white/[.06] to-white/[.015] px-7 py-6 shadow-[0_24px_50px_#0005,inset_0_1px_#ffffff13] transition-[transform,border-color,box-shadow] duration-300 ease-out hover:border-white/30 hover:shadow-[0_30px_70px_#0007,0_0_35px_#c7ea7540,inset_0_1px_#ffffff24] min-[431px]:min-h-[150px] min-[431px]:justify-start min-[431px]:gap-3 min-[431px]:px-[18px] min-[701px]:min-h-[180px] min-[701px]:gap-[17px] min-[701px]:px-6">
          <span
            class="partner-mark relative z-[1] grid h-[54px] w-[54px] flex-none place-items-center rounded-[17px] text-[22px] font-black tracking-[-.06em] shadow-[0_12px_22px_#0005,inset_0_1px_#ffffff25,inset_0_-7px_12px_#0003] min-[701px]:h-16 min-[701px]:w-16 min-[701px]:rounded-[20px]">W</span><span
            class="partner-copy relative z-[1] text-left"><span
              class="block text-[17px] font-extrabold tracking-[-.03em]">Whole</span></span>
        </article>
        <article
          class="partner-card relative isolate flex min-h-[115px] items-center justify-start gap-3 overflow-hidden rounded-[22px] border border-white/10 bg-gradient-to-br from-white/[.06] to-white/[.015] px-7 py-6 shadow-[0_24px_50px_#0005,inset_0_1px_#ffffff13] transition-[transform,border-color,box-shadow] duration-300 ease-out hover:border-white/30 hover:shadow-[0_30px_70px_#0007,0_0_35px_#c7ea7540,inset_0_1px_#ffffff24] min-[431px]:min-h-[150px] min-[431px]:justify-start min-[431px]:gap-3 min-[431px]:px-[18px] min-[701px]:min-h-[180px] min-[701px]:gap-[17px] min-[701px]:px-6">
          <span
            class="partner-mark relative z-[1] grid h-[54px] w-[54px] flex-none place-items-center rounded-[17px] text-[22px] font-black tracking-[-.06em] shadow-[0_12px_22px_#0005,inset_0_1px_#ffffff25,inset_0_-7px_12px_#0003] min-[701px]:h-16 min-[701px]:w-16 min-[701px]:rounded-[20px]">P</span><span
            class="partner-copy relative z-[1] text-left"><span
              class="block text-[17px] font-extrabold tracking-[-.03em]">Prevou</span></span>
        </article>
        <article
          class="partner-card relative isolate flex min-h-[115px] items-center justify-start gap-3 overflow-hidden rounded-[22px] border border-white/10 bg-gradient-to-br from-white/[.06] to-white/[.015] px-7 py-6 shadow-[0_24px_50px_#0005,inset_0_1px_#ffffff13] transition-[transform,border-color,box-shadow] duration-300 ease-out hover:border-white/30 hover:shadow-[0_30px_70px_#0007,0_0_35px_#c7ea7540,inset_0_1px_#ffffff24] min-[431px]:min-h-[150px] min-[431px]:justify-start min-[431px]:gap-3 min-[431px]:px-[18px] min-[701px]:min-h-[180px] min-[701px]:gap-[17px] min-[701px]:px-6">
          <span
            class="partner-mark relative z-[1] grid h-[54px] w-[54px] flex-none place-items-center rounded-[17px] text-[22px] font-black tracking-[-.06em] shadow-[0_12px_22px_#0005,inset_0_1px_#ffffff25,inset_0_-7px_12px_#0003] min-[701px]:h-16 min-[701px]:w-16 min-[701px]:rounded-[20px]">P</span><span
            class="partner-copy relative z-[1] text-left"><span
              class="block text-[17px] font-extrabold tracking-[-.03em]">Puzzle</span></span>
        </article>
        <article
          class="partner-card relative isolate flex min-h-[115px] items-center justify-start gap-3 overflow-hidden rounded-[22px] border border-white/10 bg-gradient-to-br from-white/[.06] to-white/[.015] px-7 py-6 shadow-[0_24px_50px_#0005,inset_0_1px_#ffffff13] transition-[transform,border-color,box-shadow] duration-300 ease-out hover:border-white/30 hover:shadow-[0_30px_70px_#0007,0_0_35px_#c7ea7540,inset_0_1px_#ffffff24] min-[431px]:min-h-[150px] min-[431px]:justify-start min-[431px]:gap-3 min-[431px]:px-[18px] min-[701px]:min-h-[180px] min-[701px]:gap-[17px] min-[701px]:px-6">
          <span
            class="partner-mark relative z-[1] grid h-[54px] w-[54px] flex-none place-items-center rounded-[17px] text-[22px] font-black tracking-[-.06em] shadow-[0_12px_22px_#0005,inset_0_1px_#ffffff25,inset_0_-7px_12px_#0003] min-[701px]:h-16 min-[701px]:w-16 min-[701px]:rounded-[20px]">R</span><span
            class="partner-copy relative z-[1] text-left"><span
              class="block text-[17px] font-extrabold tracking-[-.03em]">Relay</span></span>
        </article>
        <article
          class="partner-card relative isolate flex min-h-[115px] items-center justify-start gap-3 overflow-hidden rounded-[22px] border border-white/10 bg-gradient-to-br from-white/[.06] to-white/[.015] px-7 py-6 shadow-[0_24px_50px_#0005,inset_0_1px_#ffffff13] transition-[transform,border-color,box-shadow] duration-300 ease-out hover:border-white/30 hover:shadow-[0_30px_70px_#0007,0_0_35px_#c7ea7540,inset_0_1px_#ffffff24] min-[431px]:min-h-[150px] min-[431px]:justify-start min-[431px]:gap-3 min-[431px]:px-[18px] min-[701px]:min-h-[180px] min-[701px]:gap-[17px] min-[701px]:px-6">
          <span
            class="partner-mark relative z-[1] grid h-[54px] w-[54px] flex-none place-items-center rounded-[17px] text-[22px] font-black tracking-[-.06em] shadow-[0_12px_22px_#0005,inset_0_1px_#ffffff25,inset_0_-7px_12px_#0003] min-[701px]:h-16 min-[701px]:w-16 min-[701px]:rounded-[20px]">CH</span><span
            class="partner-copy relative z-[1] text-left"><span
              class="block text-[17px] font-extrabold tracking-[-.03em]">CH. CO. INC</span><span
              class="mt-1.5 block text-[10px] uppercase tracking-[.14em] text-slate-400">30 years licensed and
              insured</span></span>
        </article>
        <article
          class="partner-card relative isolate flex min-h-[115px] items-center justify-start gap-3 overflow-hidden rounded-[22px] border border-white/10 bg-gradient-to-br from-white/[.06] to-white/[.015] px-7 py-6 shadow-[0_24px_50px_#0005,inset_0_1px_#ffffff13] transition-[transform,border-color,box-shadow] duration-300 ease-out hover:border-white/30 hover:shadow-[0_30px_70px_#0007,0_0_35px_#c7ea7540,inset_0_1px_#ffffff24] min-[431px]:min-h-[150px] min-[431px]:justify-start min-[431px]:gap-3 min-[431px]:px-[18px] min-[701px]:min-h-[180px] min-[701px]:gap-[17px] min-[701px]:px-6">
          <span
            class="partner-mark relative z-[1] grid h-[54px] w-[54px] flex-none place-items-center rounded-[17px] text-[22px] font-black tracking-[-.06em] shadow-[0_12px_22px_#0005,inset_0_1px_#ffffff25,inset_0_-7px_12px_#0003] min-[701px]:h-16 min-[701px]:w-16 min-[701px]:rounded-[20px]">SB</span><span
            class="partner-copy relative z-[1] text-left"><span
              class="block text-[17px] font-extrabold tracking-[-.03em]">Synergy Black</span><span
              class="mt-1.5 block text-[10px] uppercase tracking-[.14em] text-slate-400">Solutions</span></span>
        </article>
        <article
          class="partner-card relative isolate flex min-h-[115px] items-center justify-start gap-3 overflow-hidden rounded-[22px] border border-white/10 bg-gradient-to-br from-white/[.06] to-white/[.015] px-7 py-6 shadow-[0_24px_50px_#0005,inset_0_1px_#ffffff13] transition-[transform,border-color,box-shadow] duration-300 ease-out hover:border-white/30 hover:shadow-[0_30px_70px_#0007,0_0_35px_#c7ea7540,inset_0_1px_#ffffff24] min-[431px]:min-h-[150px] min-[431px]:justify-start min-[431px]:gap-3 min-[431px]:px-[18px] min-[701px]:min-h-[180px] min-[701px]:gap-[17px] min-[701px]:px-6">
          <span
            class="partner-mark relative z-[1] grid h-[54px] w-[54px] flex-none place-items-center rounded-[17px] text-[22px] font-black tracking-[-.06em] shadow-[0_12px_22px_#0005,inset_0_1px_#ffffff25,inset_0_-7px_12px_#0003] min-[701px]:h-16 min-[701px]:w-16 min-[701px]:rounded-[20px]">MS</span><span
            class="partner-copy relative z-[1] text-left"><span
              class="block text-[17px] font-extrabold tracking-[-.03em]">International Project</span><span
              class="mt-1.5 block text-[10px] uppercase tracking-[.14em] text-slate-400">Project Management | Interior
              Design | FF&E</span></span>
        </article>
        <article
          class="partner-card relative isolate flex min-h-[115px] items-center justify-start gap-3 overflow-hidden rounded-[22px] border border-white/10 bg-gradient-to-br from-white/[.06] to-white/[.015] px-7 py-6 shadow-[0_24px_50px_#0005,inset_0_1px_#ffffff13] transition-[transform,border-color,box-shadow] duration-300 ease-out hover:border-white/30 hover:shadow-[0_30px_70px_#0007,0_0_35px_#c7ea7540,inset_0_1px_#ffffff24] min-[431px]:min-h-[150px] min-[431px]:justify-start min-[431px]:gap-3 min-[431px]:px-[18px] min-[701px]:min-h-[180px] min-[701px]:gap-[17px] min-[701px]:px-6">
          <span
            class="partner-mark relative z-[1] grid h-[54px] w-[54px] flex-none place-items-center rounded-[17px] text-[22px] font-black tracking-[-.06em] shadow-[0_12px_22px_#0005,inset_0_1px_#ffffff25,inset_0_-7px_12px_#0003] min-[701px]:h-16 min-[701px]:w-16 min-[701px]:rounded-[20px]">L</span><span
            class="partner-copy relative z-[1] text-left"><span
              class="block text-[17px] font-extrabold tracking-[-.03em]">LAKAS</span><span
              class="mt-1.5 block text-[10px] uppercase tracking-[.14em] text-slate-400">Solutions</span></span>
        </article>
        <article
          class="partner-card relative isolate flex min-h-[115px] items-center justify-start gap-3 overflow-hidden rounded-[22px] border border-white/10 bg-gradient-to-br from-white/[.06] to-white/[.015] px-7 py-6 shadow-[0_24px_50px_#0005,inset_0_1px_#ffffff13] transition-[transform,border-color,box-shadow] duration-300 ease-out hover:border-white/30 hover:shadow-[0_30px_70px_#0007,0_0_35px_#c7ea7540,inset_0_1px_#ffffff24] min-[431px]:min-h-[150px] min-[431px]:justify-start min-[431px]:gap-3 min-[431px]:px-[18px] min-[701px]:min-h-[180px] min-[701px]:gap-[17px] min-[701px]:px-6">
          <span
            class="partner-mark relative z-[1] grid h-[54px] w-[54px] flex-none place-items-center rounded-[17px] text-[22px] font-black tracking-[-.06em] shadow-[0_12px_22px_#0005,inset_0_1px_#ffffff25,inset_0_-7px_12px_#0003] min-[701px]:h-16 min-[701px]:w-16 min-[701px]:rounded-[20px]">MD</span><span
            class="partner-copy relative z-[1] text-left"><span
              class="block text-[17px] font-extrabold tracking-[-.03em]">The Mullholand Drive</span><span
              class="mt-1.5 block text-[10px] uppercase tracking-[.14em] text-slate-400">Company</span></span>
        </article>
      </div>
    </section>
    <p class="mt-[27px] text-xs text-slate-500">Alternate partner logo concept · Circular brand seals</p>
  </main>
  <!-- Contact Section: Tailwind redesign; keeps forms/contact.php and all POST field names intact -->
  <section id="contact"
    class="contact section relative isolate overflow-hidden bg-slate-950 py-20 text-slate-100 sm:py-24">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 overflow-hidden">
      <div class="absolute -left-32 top-10 h-80 w-80 rounded-full bg-teal-500/10 blur-3xl"></div>
      <div class="absolute -right-24 bottom-0 h-96 w-96 rounded-full bg-cyan-500/10 blur-3xl"></div>
      <div
        class="absolute inset-0 opacity-[.08] [background-image:linear-gradient(rgba(255,255,255,.15)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,.15)_1px,transparent_1px)] [background-size:56px_56px] [mask-image:radial-gradient(ellipse_at_center,black,transparent_75%)]">
      </div>
    </div>
    <div class="container mx-auto max-w-7xl px-5 sm:px-8">
      <div class="mx-auto mb-12 max-w-3xl text-center" data-aos="fade-up">
        <span
          class="inline-flex items-center gap-2 rounded-full border border-teal-300/20 bg-teal-300/[.08] px-4 py-2 text-xs font-bold uppercase tracking-[.18em] text-teal-200"><span
            class="h-2 w-2 animate-pulse rounded-full bg-teal-300"></span>Let’s make work lighter</span>
        <h2 class="mt-5 text-sm font-semibold uppercase tracking-[.22em] text-slate-400">Contact JC VA Agency</h2>
        <p class="mt-3 text-4xl font-extrabold tracking-tight text-white sm:text-5xl">Tell us what you <span
            class="bg-gradient-to-r from-teal-200 to-cyan-300 bg-clip-text text-transparent">need help with.</span></p>
        <p class="mx-auto mt-5 max-w-2xl text-base leading-7 text-slate-400 sm:text-lg">Share a little about your
          business and goals. Our team will get back to you to explore the right support.</p>
      </div>
      <div class="grid gap-7 lg:grid-cols-[.85fr_1.15fr] lg:gap-8">
        <aside class="grid gap-4 sm:grid-cols-2 lg:grid-cols-1" aria-label="Contact information" data-aos="fade-up"
          data-aos-delay="100">
          <a href="https://maps.google.com/?q=9th+Floor+Sinocan+Building+Aseana+Business+Park+Paranaque+City"
            target="_blank" rel="noopener noreferrer"
            class="group rounded-3xl border border-white/10 bg-white/[.045] p-5 shadow-xl shadow-black/10 transition duration-300 hover:-translate-y-1 hover:border-teal-300/40 hover:bg-white/[.07] sm:p-6"><span
              class="grid h-11 w-11 place-items-center rounded-2xl bg-teal-300/10 text-teal-200 transition group-hover:bg-teal-300 group-hover:text-slate-950"
              aria-hidden="true">⌖</span>
            <h3 class="mt-4 text-lg font-bold text-white">Visit our office</h3>
            <p class="mt-2 leading-6 text-slate-400">9th Floor Sinocan Building<br>Aseana Business Park<br>Parañaque
              City, Philippines</p><span
              class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-teal-200">View location <span
                aria-hidden="true" class="transition-transform group-hover:translate-x-1">→</span></span>
          </a>
          <div class="rounded-3xl border border-white/10 bg-white/[.045] p-5 shadow-xl shadow-black/10 sm:p-6"><span
              class="grid h-11 w-11 place-items-center rounded-2xl bg-cyan-300/10 text-cyan-200"
              aria-hidden="true">✆</span>
            <h3 class="mt-4 text-lg font-bold text-white">Call our team</h3><a
              class="mt-2 block text-slate-400 transition hover:text-teal-200" href="tel:+639620984532">+63 962 098 4532
              <span class="text-xs text-slate-500">(PH)</span></a><a
              class="mt-1 block text-slate-400 transition hover:text-teal-200" href="tel:+16465471249">+1 646 547 1249
              <span class="text-xs text-slate-500">(US)</span></a>
          </div>
          <div class="rounded-3xl border border-white/10 bg-white/[.045] p-5 shadow-xl shadow-black/10 sm:p-6"><span
              class="grid h-11 w-11 place-items-center rounded-2xl bg-violet-300/10 text-violet-200"
              aria-hidden="true">✉</span>
            <h3 class="mt-4 text-lg font-bold text-white">Email us</h3><a
              class="mt-2 block break-words text-slate-400 transition hover:text-teal-200"
              href="mailto:inquiry@jcvaagency.ph">inquiry@jcvaagency.ph</a><a
              class="mt-1 block break-words text-slate-400 transition hover:text-teal-200"
              href="mailto:career@jcvaagency.ph">career@jcvaagency.ph</a>
          </div>
          <div class="rounded-3xl border border-white/10 bg-white/[.045] p-5 shadow-xl shadow-black/10 sm:p-6"><span
              class="grid h-11 w-11 place-items-center rounded-2xl bg-amber-300/10 text-amber-200"
              aria-hidden="true">◷</span>
            <h3 class="mt-4 text-lg font-bold text-white">Office hours</h3>
            <p class="mt-2 text-slate-400">Monday – Saturday</p>
            <p class="mt-1 text-slate-400">8:00 AM – 5:00 PM <span class="text-xs text-slate-500">(Central Time)</span>
            </p>
          </div>
          <div
            class="hidden rounded-3xl border border-teal-200/15 bg-gradient-to-br from-teal-300/[.12] to-cyan-300/[.04] p-6 lg:block">
            <p class="text-sm font-semibold text-teal-100">A good first step</p>
            <p class="mt-2 text-sm leading-6 text-slate-300">No need to have everything figured out. Tell us the tasks
              taking up your time, and we’ll help you map out the next move.</p>
          </div>
        </aside>
        <div
          class="rounded-[2rem] border border-white/10 bg-slate-900/80 p-5 shadow-2xl shadow-black/30 backdrop-blur-xl sm:p-8 lg:p-10"
          data-aos="fade-up" data-aos-delay="200">
          <div class="mb-7 flex items-start justify-between gap-4">
            <div>
              <p class="text-xs font-bold uppercase tracking-[.18em] text-teal-200">Send an inquiry</p>
              <h3 class="mt-2 text-2xl font-bold text-white">We’re ready to listen.</h3>
            </div><span
              class="hidden rounded-full border border-white/10 bg-white/5 px-3 py-1.5 text-xs text-slate-400 sm:inline-flex sm:items-center sm:gap-2"><span
                class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>Typically replies within 1 business day</span>
          </div>
          <form action="forms/contact.php" method="post" class="php-email-form space-y-5" data-aos="fade-up"
            data-aos-delay="200">
            <div class="grid gap-5 sm:grid-cols-2">
              <label class="block"><span class="mb-2 block text-sm font-medium text-slate-300">Your name <span
                    class="text-teal-300">*</span></span><input type="text" name="name" autocomplete="name"
                  placeholder="e.g. Alex Reyes" required
                  class="w-full rounded-xl border border-white/10 bg-slate-950/70 px-4 py-3.5 text-white outline-none transition placeholder:text-slate-600 hover:border-white/20 focus:border-teal-300/70 focus:ring-4 focus:ring-teal-300/10"></label>
              <label class="block"><span class="mb-2 block text-sm font-medium text-slate-300">Email address <span
                    class="text-teal-300">*</span></span><input type="email" name="email" autocomplete="email"
                  placeholder="you@company.com" required
                  class="w-full rounded-xl border border-white/10 bg-slate-950/70 px-4 py-3.5 text-white outline-none transition placeholder:text-slate-600 hover:border-white/20 focus:border-teal-300/70 focus:ring-4 focus:ring-teal-300/10"></label>
              <label class="block"><span class="mb-2 block text-sm font-medium text-slate-300">Company <span
                    class="text-teal-300">*</span></span><input type="text" name="company" autocomplete="organization"
                  placeholder="Your company name" required
                  class="w-full rounded-xl border border-white/10 bg-slate-950/70 px-4 py-3.5 text-white outline-none transition placeholder:text-slate-600 hover:border-white/20 focus:border-teal-300/70 focus:ring-4 focus:ring-teal-300/10"></label>
              <label class="block"><span class="mb-2 block text-sm font-medium text-slate-300">Nature of business <span
                    class="text-teal-300">*</span></span><input type="text" name="natureofbusiness"
                  placeholder="e.g. E-commerce, consulting" required
                  class="w-full rounded-xl border border-white/10 bg-slate-950/70 px-4 py-3.5 text-white outline-none transition placeholder:text-slate-600 hover:border-white/20 focus:border-teal-300/70 focus:ring-4 focus:ring-teal-300/10"></label>
              <label class="block"><span class="mb-2 block text-sm font-medium text-slate-300">Subject <span
                    class="text-teal-300">*</span></span><input type="text" name="subject"
                  placeholder="How can we help?" required
                  class="w-full rounded-xl border border-white/10 bg-slate-950/70 px-4 py-3.5 text-white outline-none transition placeholder:text-slate-600 hover:border-white/20 focus:border-teal-300/70 focus:ring-4 focus:ring-teal-300/10"></label>
              <label class="block"><span class="mb-2 block text-sm font-medium text-slate-300">Website or social media
                  <span class="text-teal-300">*</span></span><input type="text" name="website"
                  placeholder="https:// or @yourbusiness" required
                  class="w-full rounded-xl border border-white/10 bg-slate-950/70 px-4 py-3.5 text-white outline-none transition placeholder:text-slate-600 hover:border-white/20 focus:border-teal-300/70 focus:ring-4 focus:ring-teal-300/10"></label>
            </div>
            <label class="block"><span class="mb-2 block text-sm font-medium text-slate-300">Tell us what you’re looking
                for <span class="text-teal-300">*</span></span><textarea id="contact-message" name="message" rows="5"
                maxlength="1200" placeholder="What would you like your VA to take off your plate?" required
                class="w-full resize-y rounded-xl border border-white/10 bg-slate-950/70 px-4 py-3.5 text-white outline-none transition placeholder:text-slate-600 hover:border-white/20 focus:border-teal-300/70 focus:ring-4 focus:ring-teal-300/10"></textarea><span
                class="mt-2 block text-right text-xs text-slate-500"><span
                  id="contact-message-count">0</span>/1200</span></label>
            <div
              class="loading hidden rounded-xl border border-teal-300/20 bg-teal-300/5 px-4 py-3 text-sm text-teal-100"
              role="status">Sending your message…</div>
            <div
              class="error-message hidden rounded-xl border border-rose-400/20 bg-rose-400/5 px-4 py-3 text-sm text-rose-200"
              role="alert"></div>
            <div
              class="sent-message hidden rounded-xl border border-emerald-400/20 bg-emerald-400/5 px-4 py-3 text-sm text-emerald-200"
              role="status">Your message has been sent. Thank you!</div>
            <div class="flex flex-col gap-4 pt-1 sm:flex-row sm:items-center sm:justify-between">
              <p class="text-xs leading-5 text-slate-500">By sending this form, you agree that our team may contact you
                about your inquiry.</p><button type="submit"
                class="group inline-flex shrink-0 items-center justify-center gap-3 rounded-xl bg-gradient-to-r from-teal-300 to-cyan-300 px-6 py-3.5 font-bold text-slate-950 shadow-lg shadow-teal-950/30 transition hover:-translate-y-0.5 hover:shadow-xl hover:shadow-teal-950/40 focus:outline-none focus:ring-4 focus:ring-teal-200/30">Send
                inquiry <span aria-hidden="true"
                  class="transition-transform group-hover:translate-x-1">→</span></button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!--FAQ -->
  <section id="faq"
    class="faq section relative overflow-hidden bg-gradient-to-b from-white to-slate-50 py-20 text-slate-800 sm:py-24">
    <div aria-hidden="true"
      class="pointer-events-none absolute -right-24 top-12 h-72 w-72 rounded-full bg-teal-100/70 blur-3xl"></div>
    <div class="container relative mx-auto max-w-7xl px-5 sm:px-8">
      <div class="mx-auto mb-12 max-w-3xl text-center" data-aos="fade-up">
        <span
          class="inline-flex items-center gap-2 rounded-full border border-teal-200 bg-teal-50 px-4 py-2 text-xs font-bold uppercase tracking-[.18em] text-teal-800"><span
            class="h-2 w-2 rounded-full bg-teal-500"></span>Here to help</span>
        <h2 class="mt-5 text-sm font-semibold uppercase tracking-[.22em] text-slate-500">Frequently asked questions</h2>
        <p class="mt-3 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl">Good questions. <span
            class="bg-gradient-to-r from-teal-600 to-cyan-600 bg-clip-text text-transparent">Clear answers.</span></p>
        <p class="mx-auto mt-5 max-w-2xl text-base leading-7 text-slate-600 sm:text-lg">Learn how our virtual assistant
          services work, what to expect, and how we support your business.</p>
      </div>
      <div class="grid items-start gap-8 lg:grid-cols-[.7fr_1.3fr] lg:gap-12">
        <aside class="rounded-[2rem] bg-slate-900 p-7 text-white shadow-xl shadow-slate-900/10 sm:p-9"
          data-aos="fade-up">
          <span class="grid h-12 w-12 place-items-center rounded-2xl bg-teal-300/15 text-2xl text-teal-200"
            aria-hidden="true">?</span>
          <p class="mt-6 text-2xl font-bold leading-tight">Still have a question?</p>
          <p class="mt-3 leading-7 text-slate-300">Tell us what you need. We’ll help you find the right kind of support
            for your team.</p>
          <a href="#contact"
            class="group mt-7 inline-flex items-center gap-3 rounded-xl bg-teal-300 px-5 py-3 font-bold text-slate-950 transition hover:-translate-y-0.5 hover:bg-teal-200 focus:outline-none focus:ring-4 focus:ring-teal-200/40">Talk
            to our team <span class="transition-transform group-hover:translate-x-1" aria-hidden="true">→</span></a>
          <div class="mt-8 border-t border-white/10 pt-5">
            <p class="text-sm text-slate-400">Prefer email?</p><a href="mailto:inquiry@jcvaagency.ph"
              class="mt-1 inline-block font-semibold text-teal-200 hover:text-teal-100">inquiry@jcvaagency.ph</a>
          </div>
        </aside>
        <div class="space-y-3" data-aos="fade-up" data-aos-delay="100" aria-label="Frequently asked questions">
          <details
            class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-teal-200 hover:shadow-md open:border-teal-200 open:shadow-md sm:p-6">
            <summary
              class="flex cursor-pointer list-none items-center justify-between gap-5 text-left text-base font-bold text-slate-900 marker:content-none">
              <span class="flex items-start gap-4"><span
                  class="text-sm font-bold tracking-wide text-teal-700">01</span>What is a Virtual Assistant
                (VA)?</span><span
                class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-slate-100 text-slate-500 transition group-open:rotate-45 group-open:bg-teal-100 group-open:text-teal-800"
                aria-hidden="true">+</span></summary>
            <div class="ml-10 mt-4 border-l-2 border-teal-100 pl-4 text-sm leading-7 text-slate-600">A Virtual Assistant
              is a professional who provides administrative, creative, technical, or specialized support to businesses
              remotely. VAs help with tasks like scheduling, email management, social media, customer service, and more,
              allowing you to focus on growing your business.</div>
          </details>
          <details
            class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-teal-200 hover:shadow-md open:border-teal-200 open:shadow-md sm:p-6">
            <summary
              class="flex cursor-pointer list-none items-center justify-between gap-5 text-left text-base font-bold text-slate-900 marker:content-none">
              <span class="flex items-start gap-4"><span
                  class="text-sm font-bold tracking-wide text-teal-700">02</span>What services do you offer?</span><span
                class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-slate-100 text-slate-500 transition group-open:rotate-45 group-open:bg-teal-100 group-open:text-teal-800"
                aria-hidden="true">+</span></summary>
            <div class="ml-10 mt-4 border-l-2 border-teal-100 pl-4 text-sm leading-7 text-slate-600">We provide flexible
              virtual assistant support for business operations, administration, customer care, marketing, and more. <a
                class="font-semibold text-teal-700 underline decoration-teal-300 underline-offset-4 hover:text-teal-900"
                href="#services">Explore our services</a>.</div>
          </details>
          <details
            class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-teal-200 hover:shadow-md open:border-teal-200 open:shadow-md sm:p-6">
            <summary
              class="flex cursor-pointer list-none items-center justify-between gap-5 text-left text-base font-bold text-slate-900 marker:content-none">
              <span class="flex items-start gap-4"><span
                  class="text-sm font-bold tracking-wide text-teal-700">03</span>How do I hire a Virtual Assistant from
                your agency?</span><span
                class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-slate-100 text-slate-500 transition group-open:rotate-45 group-open:bg-teal-100 group-open:text-teal-800"
                aria-hidden="true">+</span></summary>
            <div class="ml-10 mt-4 border-l-2 border-teal-100 pl-4 text-sm leading-7 text-slate-600">Hiring is simple.
              Contact us through our <a
                class="font-semibold text-teal-700 underline decoration-teal-300 underline-offset-4 hover:text-teal-900"
                href="#contact">contact page</a> or schedule a consultation. We’ll discuss your business needs, assign
              the right VA, and get started quickly.</div>
          </details>
          <details
            class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-teal-200 hover:shadow-md open:border-teal-200 open:shadow-md sm:p-6">
            <summary
              class="flex cursor-pointer list-none items-center justify-between gap-5 text-left text-base font-bold text-slate-900 marker:content-none">
              <span class="flex items-start gap-4"><span
                  class="text-sm font-bold tracking-wide text-teal-700">04</span>How do you ensure confidentiality and
                security?</span><span
                class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-slate-100 text-slate-500 transition group-open:rotate-45 group-open:bg-teal-100 group-open:text-teal-800"
                aria-hidden="true">+</span></summary>
            <div class="ml-10 mt-4 border-l-2 border-teal-100 pl-4 text-sm leading-7 text-slate-600">We take data
              protection seriously. All our VAs sign a Non-Disclosure Agreement (NDA), and we use secure tools to handle
              your information.</div>
          </details>
          <details
            class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-teal-200 hover:shadow-md open:border-teal-200 open:shadow-md sm:p-6">
            <summary
              class="flex cursor-pointer list-none items-center justify-between gap-5 text-left text-base font-bold text-slate-900 marker:content-none">
              <span class="flex items-start gap-4"><span
                  class="text-sm font-bold tracking-wide text-teal-700">05</span>What are your pricing
                plans?</span><span
                class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-slate-100 text-slate-500 transition group-open:rotate-45 group-open:bg-teal-100 group-open:text-teal-800"
                aria-hidden="true">+</span></summary>
            <div class="ml-10 mt-4 border-l-2 border-teal-100 pl-4 text-sm leading-7 text-slate-600">We offer flexible
              plans based on your needs, including hourly, weekly, or monthly packages. <a
                class="font-semibold text-teal-700 underline decoration-teal-300 underline-offset-4 hover:text-teal-900"
                href="#contact">Contact us</a> for a custom quote.</div>
          </details>
          <details
            class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-teal-200 hover:shadow-md open:border-teal-200 open:shadow-md sm:p-6">
            <summary
              class="flex cursor-pointer list-none items-center justify-between gap-5 text-left text-base font-bold text-slate-900 marker:content-none">
              <span class="flex items-start gap-4"><span
                  class="text-sm font-bold tracking-wide text-teal-700">06</span>Can I hire a VA for a short-term
                project?</span><span
                class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-slate-100 text-slate-500 transition group-open:rotate-45 group-open:bg-teal-100 group-open:text-teal-800"
                aria-hidden="true">+</span></summary>
            <div class="ml-10 mt-4 border-l-2 border-teal-100 pl-4 text-sm leading-7 text-slate-600">Yes. We offer both
              short-term and long-term services. Whether it’s a one-time project or ongoing support, we’ve got you
              covered.</div>
          </details>
          <details
            class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-teal-200 hover:shadow-md open:border-teal-200 open:shadow-md sm:p-6">
            <summary
              class="flex cursor-pointer list-none items-center justify-between gap-5 text-left text-base font-bold text-slate-900 marker:content-none">
              <span class="flex items-start gap-4"><span
                  class="text-sm font-bold tracking-wide text-teal-700">07</span>Do you work with international
                clients?</span><span
                class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-slate-100 text-slate-500 transition group-open:rotate-45 group-open:bg-teal-100 group-open:text-teal-800"
                aria-hidden="true">+</span></summary>
            <div class="ml-10 mt-4 border-l-2 border-teal-100 pl-4 text-sm leading-7 text-slate-600">Absolutely. We
              provide virtual assistance to clients worldwide, regardless of time zones.</div>
          </details>
          <details
            class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-teal-200 hover:shadow-md open:border-teal-200 open:shadow-md sm:p-6">
            <summary
              class="flex cursor-pointer list-none items-center justify-between gap-5 text-left text-base font-bold text-slate-900 marker:content-none">
              <span class="flex items-start gap-4"><span
                  class="text-sm font-bold tracking-wide text-teal-700">08</span>How do I communicate with my
                VA?</span><span
                class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-slate-100 text-slate-500 transition group-open:rotate-45 group-open:bg-teal-100 group-open:text-teal-800"
                aria-hidden="true">+</span></summary>
            <div class="ml-10 mt-4 border-l-2 border-teal-100 pl-4 text-sm leading-7 text-slate-600">We use tools like
              Slack, Zoom, Teams, and email for easy and efficient communication.</div>
          </details>
          <details
            class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-teal-200 hover:shadow-md open:border-teal-200 open:shadow-md sm:p-6">
            <summary
              class="flex cursor-pointer list-none items-center justify-between gap-5 text-left text-base font-bold text-slate-900 marker:content-none">
              <span class="flex items-start gap-4"><span
                  class="text-sm font-bold tracking-wide text-teal-700">09</span>What if I’m not satisfied with my
                VA?</span><span
                class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-slate-100 text-slate-500 transition group-open:rotate-45 group-open:bg-teal-100 group-open:text-teal-800"
                aria-hidden="true">+</span></summary>
            <div class="ml-10 mt-4 border-l-2 border-teal-100 pl-4 text-sm leading-7 text-slate-600">Your satisfaction
              is our priority. If you’re not happy, we’ll assign another VA that better fits your requirements.</div>
          </details>
          <details
            class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-teal-200 hover:shadow-md open:border-teal-200 open:shadow-md sm:p-6">
            <summary
              class="flex cursor-pointer list-none items-center justify-between gap-5 text-left text-base font-bold text-slate-900 marker:content-none">
              <span class="flex items-start gap-4"><span
                  class="text-sm font-bold tracking-wide text-teal-700">10</span>Why should I hire a VA from your agency
                instead of a freelancer?</span><span
                class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-slate-100 text-slate-500 transition group-open:rotate-45 group-open:bg-teal-100 group-open:text-teal-800"
                aria-hidden="true">+</span></summary>
            <div class="ml-10 mt-4 border-l-2 border-teal-100 pl-4 text-sm leading-7 text-slate-600">With us, you get
              professional, trained, and reliable VAs backed by agency support, quality checks, and guaranteed
              replacements—support you may not get with an individual freelancer.</div>
          </details>
        </div>
      </div>
    </div>
  </section>
  <!-- Appointment Section: Tailwind redesign. Keep within the PHP site so the date expression and endpoint run. -->
<section id="appointment" class="appointment section relative overflow-hidden bg-white py-20 text-slate-800 sm:py-24">
  <div aria-hidden="true" class="pointer-events-none absolute -left-24 top-16 h-80 w-80 rounded-full bg-cyan-100/70 blur-3xl"></div>
  <div class="container relative mx-auto max-w-7xl px-5 sm:px-8">
    <div class="mx-auto mb-12 max-w-3xl text-center" data-aos="fade-up">
      <span class="inline-flex items-center gap-2 rounded-full border border-teal-200 bg-teal-50 px-4 py-2 text-xs font-bold uppercase tracking-[.18em] text-teal-800"><span class="h-2 w-2 rounded-full bg-teal-500"></span>Let’s find a time</span>
      <h2 class="mt-5 text-sm font-semibold uppercase tracking-[.22em] text-slate-500">Book a consultation</h2>
      <p class="mt-3 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl">We value your <span class="bg-gradient-to-r from-teal-600 to-cyan-600 bg-clip-text text-transparent">time.</span></p>
      <p class="mx-auto mt-5 max-w-2xl text-base leading-7 text-slate-600 sm:text-lg">Tell us about your business and choose a convenient time. We’ll use the details to make your conversation useful from the start.</p>
    </div>
    <div class="grid items-start gap-8 lg:grid-cols-[.72fr_1.28fr] lg:gap-10">
      <aside class="rounded-[2rem] bg-slate-900 p-7 text-white shadow-xl shadow-slate-900/10 sm:p-9" data-aos="fade-up">
        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-teal-300/15 text-2xl text-teal-200" aria-hidden="true">◷</span><p class="mt-6 text-2xl font-bold">A focused first conversation</p><p class="mt-3 leading-7 text-slate-300">We’ll learn about your business, understand what’s taking up your time, and talk through the support that could fit.</p>
        <div class="mt-8 space-y-4 border-t border-white/10 pt-6"><div class="flex gap-3"><span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-teal-300/15 text-sm font-bold text-teal-200">1</span><p class="pt-1 text-sm leading-6 text-slate-300">Share a few details about your company.</p></div><div class="flex gap-3"><span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-teal-300/15 text-sm font-bold text-teal-200">2</span><p class="pt-1 text-sm leading-6 text-slate-300">Pick a date, time, and timezone.</p></div><div class="flex gap-3"><span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-teal-300/15 text-sm font-bold text-teal-200">3</span><p class="pt-1 text-sm leading-6 text-slate-300">We’ll follow up to confirm your appointment.</p></div></div>
        <a href="mailto:inquiry@jcvaagency.ph" class="mt-8 inline-flex items-center gap-2 font-semibold text-teal-200 transition hover:text-teal-100">Questions? Email our team <span aria-hidden="true">→</span></a>
      </aside>
      <div class="rounded-[2rem] border border-slate-200 bg-white p-5 shadow-xl shadow-slate-900/5 sm:p-8 lg:p-10" data-aos="fade-up" data-aos-delay="100">
        <div class="mb-8"><p class="text-xs font-bold uppercase tracking-[.18em] text-teal-700">Appointment request</p><h3 class="mt-2 text-2xl font-bold text-slate-900">A few details, then we’ll take it from here.</h3><p class="mt-2 text-sm leading-6 text-slate-600"><span class="text-teal-700">*</span> Required fields</p></div>
        <form action="forms/appointment.php" method="post" role="form" class="php-email-form">
          <div class="grid gap-x-5 gap-y-5 sm:grid-cols-2 lg:grid-cols-3">
            <label class="block"><span class="mb-2 block text-sm font-semibold text-slate-700">Your name <span class="text-teal-700">*</span></span><input type="text" name="name" id="name" placeholder="Your name" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-500/10"></label>
            <label class="block"><span class="mb-2 block text-sm font-semibold text-slate-700">Company <span class="text-teal-700">*</span></span><input type="text" name="company" id="company" placeholder="Your company" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-500/10"></label>
            <label class="block"><span class="mb-2 block text-sm font-semibold text-slate-700">Email address <span class="text-teal-700">*</span></span><input type="email" name="email" id="email" placeholder="you@company.com" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-500/10"></label>
            <label class="block"><span class="mb-2 block text-sm font-semibold text-slate-700">Phone number <span class="text-teal-700">*</span></span><input type="tel" name="phone" id="phone" placeholder="Include country code" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-500/10"></label>
            <label class="block"><span class="mb-2 block text-sm font-semibold text-slate-700">Website / social media <span class="text-teal-700">*</span></span><input type="text" name="website" id="website" placeholder="Your website or profile" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-500/10"></label>
            <label class="block"><span class="mb-2 block text-sm font-semibold text-slate-700">Number of employees <span class="text-teal-700">*</span></span><input type="text" name="numberofemployee" id="numberofemployee" placeholder="Approximate team size" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-500/10"></label>
            <label class="block"><span class="mb-2 block text-sm font-semibold text-slate-700">Nature of business <span class="text-teal-700">*</span></span><input type="tel" name="natureofbusiness" id="natureofbusiness" placeholder="Industry or business type" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-500/10"></label>
            <label class="block"><span class="mb-2 block text-sm font-semibold text-slate-700">Preferred date and time <span class="text-teal-700">*</span></span><input type="datetime-local" name="date" id="date" class="datepicker w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition hover:border-slate-300 focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-500/10" value="<?php echo date('Y-m-d\TH:i'); ?>" required></label>
            <label class="block"><span class="mb-2 block text-sm font-semibold text-slate-700">Your timezone <span class="text-teal-700">*</span></span><select name="timezone" id="timezone" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-700 outline-none transition hover:border-slate-300 focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-500/10"><option value="" disabled selected>Select Timezone</option>
<option value="Pacific/Midway">(UTC -11:00) Midway Island, Samoa</option>
<option value="America/Adak">(UTC -10:00) Hawaii-Aleutian</option>
<option value="Pacific/Honolulu">(UTC -10:00) Hawaii</option>
<option value="America/Anchorage">(UTC -09:00) Alaska</option>
<option value="America/Los_Angeles">(UTC -08:00) Pacific Time (US & Canada)</option>
<option value="America/Tijuana">(UTC -08:00) Tijuana, Baja California</option>
<option value="America/Denver">(UTC -07:00) Mountain Time (US & Canada)</option>
<option value="America/Phoenix">(UTC -07:00) Arizona</option>
<option value="America/Chihuahua">(UTC -07:00) Chihuahua, La Paz, Mazatlan</option>
<option value="America/Chicago">(UTC -06:00) Central Time (US & Canada)</option>
<option value="America/Mexico_City">(UTC -06:00) Guadalajara, Mexico City, Monterrey</option>
<option value="America/Regina">(UTC -06:00) Saskatchewan</option>
<option value="America/Bogota">(UTC -05:00) Bogota, Lima, Quito, Rio Branco</option>
<option value="America/New_York">(UTC -05:00) Eastern Time (US & Canada)</option>
<option value="America/Caracas">(UTC -04:00) Caracas</option>
<option value="America/Santiago">(UTC -04:00) Santiago</option>
<option value="America/St_Johns">(UTC -03:30) Newfoundland</option>
<option value="America/Sao_Paulo">(UTC -03:00) Brasilia</option>
<option value="America/Argentina/Buenos_Aires">(UTC -03:00) Buenos Aires</option>
<option value="America/Godthab">(UTC -03:00) Greenland</option>
<option value="America/Montevideo">(UTC -03:00) Montevideo</option>
<option value="Atlantic/South_Georgia">(UTC -02:00) Mid-Atlantic</option>
<option value="Atlantic/Azores">(UTC -01:00) Azores</option>
<option value="Atlantic/Cape_Verde">(UTC -01:00) Cape Verde Is.</option>
<option value="Europe/London">(UTC +00:00) Greenwich Mean Time: Dublin, London</option>
<option value="Atlantic/Reykjavik">(UTC +00:00) Reykjavik</option>
<option value="Africa/Casablanca">(UTC +00:00) Casablanca</option>
<option value="Europe/Berlin">(UTC +01:00) Brussels, Copenhagen, Madrid, Paris</option>
<option value="Europe/Belgrade">(UTC +01:00) Belgrade, Bratislava, Budapest, Ljubljana, Prague</option>
<option value="Europe/Warsaw">(UTC +01:00) Sarajevo, Skopje, Warsaw, Zagreb</option>
<option value="Africa/Lagos">(UTC +01:00) West Central Africa</option>
<option value="Europe/Istanbul">(UTC +02:00) Istanbul</option>
<option value="Europe/Athens">(UTC +02:00) Athens, Bucharest, Sofia</option>
<option value="Africa/Cairo">(UTC +02:00) Cairo</option>
<option value="Africa/Johannesburg">(UTC +02:00) Harare, Pretoria</option>
<option value="Europe/Moscow">(UTC +03:00) Moscow, St. Petersburg, Volgograd</option>
<option value="Asia/Kuwait">(UTC +03:00) Kuwait, Riyadh, Baghdad</option>
<option value="Asia/Tehran">(UTC +03:30) Tehran</option>
<option value="Asia/Dubai">(UTC +04:00) Abu Dhabi, Muscat</option>
<option value="Asia/Baku">(UTC +04:00) Baku</option>
<option value="Europe/Samara">(UTC +04:00) Samara, Ulyanovsk, Saratov</option>
<option value="Asia/Kabul">(UTC +04:30) Kabul</option>
<option value="Asia/Karachi">(UTC +05:00) Islamabad, Karachi, Tashkent</option>
<option value="Asia/Kolkata">(UTC +05:30) Chennai, Kolkata, Mumbai, New Delhi</option>
<option value="Asia/Kathmandu">(UTC +05:45) Kathmandu</option>
<option value="Asia/Dhaka">(UTC +06:00) Astana, Dhaka</option>
<option value="Asia/Yekaterinburg">(UTC +06:00) Ekaterinburg</option>
<option value="Asia/Rangoon">(UTC +06:30) Yangon (Rangoon)</option>
<option value="Asia/Bangkok">(UTC +07:00) Bangkok, Hanoi, Jakarta</option>
<option value="Asia/Novosibirsk">(UTC +07:00) Novosibirsk</option>
<option value="Asia/Hong_Kong">(UTC +08:00) Beijing, Chongqing, Hong Kong, Urumqi</option>
<option value="Asia/Singapore">(UTC +08:00) Singapore, Kuala Lumpur</option>
<option value="Asia/Taipei">(UTC +08:00) Taipei</option>
<option value="Asia/Manila">(UTC +08:00) Manila</option>
<option value="Australia/Perth">(UTC +08:00) Perth</option>
<option value="Asia/Irkutsk">(UTC +08:00) Irkutsk, Ulaan Bataar</option>
<option value="Asia/Seoul">(UTC +09:00) Seoul</option>
<option value="Asia/Tokyo">(UTC +09:00) Tokyo</option>
<option value="Asia/Yakutsk">(UTC +09:00) Yakutsk</option>
<option value="Australia/Darwin">(UTC +09:30) Darwin</option>
<option value="Australia/Adelaide">(UTC +09:30) Adelaide</option>
<option value="Australia/Sydney">(UTC +10:00) Sydney, Canberra, Melbourne</option>
<option value="Australia/Brisbane">(UTC +10:00) Brisbane</option>
<option value="Australia/Hobart">(UTC +10:00) Hobart</option>
<option value="Asia/Vladivostok">(UTC +10:00) Vladivostok</option>
<option value="Pacific/Guam">(UTC +10:00) Guam, Port Moresby</option>
<option value="Asia/Magadan">(UTC +11:00) Magadan, Solomon Is., New Caledonia</option>
<option value="Pacific/Fiji">(UTC +12:00) Fiji, Kamchatka, Marshall Is.</option>
<option value="Pacific/Auckland">(UTC +12:00) Auckland, Wellington</option>
<option value="Pacific/Tongatapu">(UTC +13:00) Nuku'alofa</option></select></label>
          </div>
          <label class="mt-5 block"><span class="mb-2 block text-sm font-semibold text-slate-700">What kind of support are you looking for?</span><textarea name="message" rows="4" placeholder="Please specify the skills you’re looking for" class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-teal-500 focus:bg-white focus:ring-4 focus:ring-teal-500/10"></textarea></label>
          <div class="loading mt-5 rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm text-teal-800">Loading</div><div class="error-message mt-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">Something went wrong!</div><div class="sent-message mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">Your appointment request has been sent successfully. Thank you!</div>
          <div class="mt-6 flex flex-col gap-4 border-t border-slate-100 pt-6 sm:flex-row sm:items-center sm:justify-between"><p class="text-xs leading-5 text-slate-500">Submitting this form sends an appointment request. Our team will contact you to confirm availability.</p><button type="submit" class="group inline-flex shrink-0 items-center justify-center gap-3 rounded-xl bg-gradient-to-r from-teal-600 to-cyan-600 px-6 py-3.5 font-bold text-white shadow-lg shadow-teal-900/15 transition hover:-translate-y-0.5 hover:from-teal-700 hover:to-cyan-700 focus:outline-none focus:ring-4 focus:ring-teal-500/20">Request appointment <span aria-hidden="true" class="transition-transform group-hover:translate-x-1">→</span></button></div>
        </form>
      </div>
    </div>
  </div>
</section>
  <footer id="footer" class="relative overflow-hidden bg-slate-950 text-slate-300">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top_left,rgba(20,184,166,.13),transparent_42%)]"></div>
    <div class="relative mx-auto max-w-7xl px-5 pb-8 pt-14 sm:px-8 sm:pt-16">
      <div class="grid gap-10 border-b border-white/10 pb-10 sm:grid-cols-2 lg:grid-cols-12 lg:gap-8">
        <div class="lg:col-span-4">
          <a href="#stage" class="inline-flex items-center gap-3" aria-label="JC VA Agency home"><img src="assets/img/JC_Logo3.png" alt="JC VA Agency" class="h-12 w-auto object-contain"><span class="text-xl font-extrabold tracking-tight text-white">JC <span class="text-teal-300">VA Agency</span></span></a>
          <p class="mt-5 max-w-sm text-sm leading-7 text-slate-400">Reliable virtual assistant support to help your business stay focused, organized, and ready to grow.</p>
          <div class="mt-6 space-y-2 text-sm leading-6"><p class="font-semibold text-white">Visit us</p><p>9th Floor Sinocan Building<br>Aseana Business Park<br>Parañaque City, Philippines</p></div>
          <div class="mt-5 space-y-2 text-sm"><p><span class="font-semibold text-white">PH:</span> <a class="transition hover:text-teal-200" href="tel:+639620984532">+63 962 098 4532</a></p><p><span class="font-semibold text-white">US:</span> <a class="transition hover:text-teal-200" href="tel:+16465471249">+1 646 547 1249</a></p><p><span class="font-semibold text-white">Email:</span> <a class="transition hover:text-teal-200" href="mailto:inquiry@jcvaagency.ph">inquiry@jcvaagency.ph</a></p></div>
        </div>
        <nav class="lg:col-span-2" aria-label="Footer navigation"><h2 class="text-sm font-bold uppercase tracking-[.16em] text-white">Explore</h2><ul class="mt-5 space-y-3 text-sm"><li><a class="transition hover:text-teal-200" href="#stage">Home</a></li><li><a class="transition hover:text-teal-200" href="#about">About us</a></li><li><a class="transition hover:text-teal-200" href="#team">Our team</a></li><li><a class="transition hover:text-teal-200" href="#services">Services</a></li><li><a class="transition hover:text-teal-200" href="#contact">Contact</a></li><li><a class="transition hover:text-teal-200" href="#faq">FAQs</a></li><li><a class="transition hover:text-teal-200" href="#appointment">Book a consultation</a></li></ul></nav>
        <div class="lg:col-span-3"><h2 class="text-sm font-bold uppercase tracking-[.16em] text-white">Our services</h2><ul class="mt-5 space-y-3 text-sm"><li><a class="transition hover:text-teal-200" href="#services">General administrative support</a></li><li><a class="transition hover:text-teal-200" href="#services">Customer support</a></li><li><a class="transition hover:text-teal-200" href="#services">Social media management</a></li><li><a class="transition hover:text-teal-200" href="#services">Content and marketing support</a></li><li><a class="transition hover:text-teal-200" href="#services">E-commerce support</a></li><li><a class="transition hover:text-teal-200" href="#services">Personal assistance</a></li><li><a class="transition hover:text-teal-200" href="#services">Specialized services</a></li></ul></div>
        <div class="lg:col-span-3"><h2 class="text-sm font-bold uppercase tracking-[.16em] text-white">Stay connected</h2><p class="mt-5 text-sm leading-6 text-slate-400">Follow JC VA Agency for updates and practical business support.</p><a href="https://www.facebook.com/profile.php?id=61580051497306" target="_blank" rel="noopener noreferrer" aria-label="JC VA Agency on Facebook" class="mt-5 inline-flex h-11 w-11 items-center justify-center rounded-full border border-white/15 bg-white/5 text-lg text-slate-200 transition hover:-translate-y-0.5 hover:border-teal-300/50 hover:bg-teal-300/10 hover:text-teal-200"><i class="bi bi-facebook" aria-hidden="true"></i></a><a href="mailto:inquiry@jcvaagency.ph" class="mt-5 block text-sm font-semibold text-teal-200 transition hover:text-teal-100">Send us an email →</a></div>
      </div>
      <div class="flex flex-col gap-3 pt-6 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between"><p>© 2025 <strong class="font-semibold text-slate-300">JC VA Agency</strong>. All rights reserved.</p><a href="#stage" class="transition hover:text-teal-200">Back to top ↑</a></div>
    </div>
  </footer>
  <!-- Vendor JS Files -->

  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>


</body>

</html>
