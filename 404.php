<?php $pageTitle = '404 - Page Not Found'; $activePage = ''; require __DIR__ . '/includes/header.php'; ?>

<section class="error-page">
    <span class="blue-orb error-orb-one"></span>
    <span class="blue-orb error-orb-two"></span>
    <div class="error-hero">
        <div class="error-copy">
            <h1>404</h1>
            <h2>Oops! Looks like you’ve<br>taken a wrong turn.</h2>
            <p>The page you’re looking for doesn’t exist. Let’s get you back on track!</p>
            <a class="error-home-btn btn-animate" href="index.php">Go to Homepage <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="error-art" aria-hidden="true">
            <span class="error-emoji emoji-taxi">🚕</span>
            <span class="error-emoji emoji-room">🏨</span>
            <span class="error-emoji emoji-hike">🥾</span>
            <span class="error-emoji emoji-camp">⛺</span>
            <svg viewBox="0 0 760 540" role="img">
                <path class="fly-path" d="M135 110 C105 160 135 205 245 230 C330 250 352 292 295 338 C242 378 176 390 115 421" />
                <circle class="art-circle" cx="482" cy="265" r="220" />
                <g class="plane">
                    <path d="M268 154 L446 187 L444 199 L278 183 L218 216 L202 204 L256 175 L208 162 L198 143 Z" />
                    <path d="M346 170 L382 131 L399 138 L372 178 Z" />
                    <path d="M335 185 L366 225 L350 231 L305 187 Z" />
                    <line x1="282" y1="173" x2="431" y2="195" />
                </g>
                <g class="glasses">
                    <path d="M98 94 L135 84 L147 100 L137 124 L108 121 Z" />
                    <path d="M153 81 L190 74 L198 92 L187 117 L160 113 Z" />
                    <path d="M143 99 C149 94 152 93 158 96" />
                    <path d="M93 94 L73 87" />
                    <path d="M198 80 L215 66" />
                </g>
                <g class="balloons">
                    <ellipse cx="112" cy="430" rx="22" ry="31" />
                    <ellipse cx="146" cy="420" rx="17" ry="24" />
                    <path d="M112 461 L100 506 L124 506 Z" />
                    <path d="M146 444 L138 498" />
                    <line x1="112" y1="461" x2="112" y2="498" />
                    <line x1="129" y1="398" x2="129" y2="461" />
                    <line x1="146" y1="396" x2="146" y2="444" />
                </g>
                <g class="umbrella">
                    <path d="M498 95 C590 88 670 132 715 218 L452 152 C462 124 477 106 498 95 Z" />
                    <path d="M498 95 L515 227" />
                    <path d="M590 116 L560 237" />
                    <path d="M662 166 L606 259" />
                    <path d="M515 227 C510 282 510 333 527 377" />
                </g>
                <g class="suitcase">
                    <rect x="330" y="248" width="282" height="148" rx="18" />
                    <path d="M408 248 C412 219 432 210 463 210 C494 210 516 220 520 248" />
                    <rect x="390" y="238" width="16" height="168" rx="4" />
                    <rect x="520" y="238" width="16" height="168" rx="4" />
                    <line x1="398" y1="268" x2="398" y2="385" />
                    <line x1="528" y1="268" x2="528" y2="385" />
                    <circle cx="399" cy="323" r="8" />
                    <circle cx="529" cy="323" r="8" />
                </g>
                <g class="camera">
                    <rect x="345" y="220" width="48" height="34" rx="6" />
                    <rect x="357" y="211" width="20" height="12" rx="3" />
                    <circle cx="369" cy="237" r="12" />
                    <circle cx="369" cy="237" r="5" />
                    <circle cx="386" cy="228" r="3" />
                </g>
                <g class="hat">
                    <ellipse cx="592" cy="296" rx="62" ry="25" transform="rotate(54 592 296)" />
                    <path d="M579 226 C618 226 645 257 654 305 C618 329 569 307 546 268 C548 240 560 227 579 226 Z" />
                    <path d="M628 285 C655 301 670 333 679 369 L641 363 C631 329 611 306 588 292 Z" />
                </g>
                <g class="scarf">
                    <path d="M377 400 C424 376 485 365 548 381 C507 417 448 429 381 425 Z" />
                    <path d="M382 417 C342 442 325 472 300 504 C349 495 385 472 422 429 Z" />
                    <path d="M315 496 C352 466 380 442 416 420" />
                </g>
            </svg>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
