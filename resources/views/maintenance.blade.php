<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Under Maintenance — iSelect</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Open Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 20px;
            color: #3d5d8e;
        }

        .container {
            width: 100%;
            max-width: 820px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .illustration {
            width: 100%;
            max-width: 600px;
            margin-bottom: 18px;
        }

        .illustration svg {
            width: 100%;
            height: auto;
            display: block;
        }

        h1 {
            font-size: clamp(2rem, 4.8vw, 3.35rem);
            font-weight: 700;
            color: #3b5c8e;
            letter-spacing: -0.015em;
            line-height: 1.2;
            margin-bottom: 8px;
        }

        p.subtitle {
            font-size: clamp(1rem, 2vw, 1.35rem);
            font-weight: 600;
            color: #496a9b;
            line-height: 1.4;
        }

        @keyframes floatSlow {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-4px); }
        }

        @keyframes spinSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .crane-load {
            animation: floatSlow 3.6s ease-in-out infinite;
            transform-origin: center;
        }

        .gear-spin {
            animation: spinSlow 18s linear infinite;
            transform-origin: 215px 98px;
        }

        .gear-spin-reverse {
            animation: spinSlow 14s linear infinite reverse;
            transform-origin: 238px 119px;
        }

        @media (prefers-reduced-motion: reduce) {
            .crane-load, .gear-spin, .gear-spin-reverse {
                animation: none;
            }
        }
    </style>
</head>
<body>
    <main class="container">
        <div class="illustration" aria-hidden="true">
            <svg viewBox="0 0 640 340" fill="none" xmlns="http://www.w3.org/2000/svg">
                <!-- Background Floating Elements -->
                <!-- Soft Blue Gears -->
                <g class="gear-spin" fill="#B7CEFA" opacity="0.75">
                    <path d="M215 80L219 85L225 83L227 89L233 91L231 97L235 102L230 106L231 112L225 113L222 119L216 116L211 119L207 114L201 114L200 108L195 104L198 98L195 92L201 89L204 83L210 86Z"/>
                    <circle cx="215" cy="98" r="8" fill="#FFFFFF"/>
                </g>
                <g class="gear-spin-reverse" fill="#B7CEFA" opacity="0.75">
                    <path d="M238 106L241 110L246 109L247 114L251 116L249 121L251 126L246 128L244 132L239 131L235 133L232 129L227 128L228 123L225 119L229 115L229 110L234 110Z"/>
                    <circle cx="238" cy="119" r="5.5" fill="#FFFFFF"/>
                </g>

                <!-- Clock Icon -->
                <circle cx="312" cy="112" r="18" fill="#FFFFFF" stroke="#B7CEFA" stroke-width="5"/>
                <circle cx="312" cy="112" r="13" fill="#FFFFFF" stroke="#3D5D8E" stroke-width="1.6"/>
                <path d="M312 104V112L318 115" stroke="#3D5D8E" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                <!-- Clock speed lines -->
                <path d="M335 105H346M338 112H352M335 119H344" stroke="#8FB2F2" stroke-width="1.5" stroke-linecap="round"/>

                <!-- Magnifying Glass -->
                <g stroke="#B7CEFA" stroke-width="3.5" stroke-linecap="round">
                    <circle cx="412" cy="126" r="10" fill="#FFFFFF"/>
                    <line x1="404" y1="134" x2="394" y2="144"/>
                </g>
                <line x1="408" y1="126" x2="416" y2="126" stroke="#8FB2F2" stroke-width="1.8" stroke-linecap="round"/>

                <!-- Tiny Floating Accents -->
                <path d="M294 58V66M290 62H298" stroke="#3D5D8E" stroke-width="1.6" stroke-linecap="round"/>
                <path d="M312 156V164M308 160H316" stroke="#3D5D8E" stroke-width="1.6" stroke-linecap="round"/>
                <path d="M168 214V222M164 218H172" stroke="#3D5D8E" stroke-width="1.6" stroke-linecap="round"/>
                <circle cx="332" cy="70" r="2.2" fill="#3D5D8E"/>
                <circle cx="152" cy="106" r="2" fill="#3D5D8E"/>
                <circle cx="534" cy="238" r="2" fill="#3D5D8E"/>
                <circle cx="486" cy="112" r="2.2" fill="#3D5D8E"/>
                <rect x="148" y="192" width="10" height="10" stroke="#3D5D8E" stroke-width="1.5"/>
                <path d="M132 196H142M136 200H142" stroke="#8FB2F2" stroke-width="1.4" stroke-linecap="round"/>
                <rect x="372" y="294" width="10" height="10" stroke="#3D5D8E" stroke-width="1.4"/>
                <path d="M388 296H396M388 300H394" stroke="#8FB2F2" stroke-width="1.4" stroke-linecap="round"/>
                <line x1="286" y1="138" x2="338" y2="138" stroke="#3D5D8E" stroke-width="1.8" stroke-linecap="round"/>
                <line x1="128" y1="146" x2="174" y2="146" stroke="#3D5D8E" stroke-width="1.5" stroke-linecap="round"/>
                <line x1="528" y1="194" x2="578" y2="194" stroke="#3D5D8E" stroke-width="1.6" stroke-linecap="round"/>
                <line x1="78" y1="294" x2="108" y2="294" stroke="#B7CEFA" stroke-width="1.5" stroke-linecap="round"/>

                <!-- Ground Baseline -->
                <line x1="60" y1="316" x2="594" y2="316" stroke="#3D5D8E" stroke-width="2" stroke-linecap="round"/>

                <!-- Left Potted Cactus -->
                <g>
                    <!-- Cactus Body -->
                    <path d="M142 284V242C142 234 156 234 156 242V284" fill="#6BE462"/>
                    <!-- Left arm -->
                    <path d="M142 268H134C130 268 128 265 128 261V250C128 245 135 245 135 250V260H142" fill="#6BE462"/>
                    <!-- Right arm -->
                    <path d="M156 263H164C168 263 170 260 170 256V247C170 242 163 242 163 247V255H156" fill="#6BE462"/>
                    <!-- Pot -->
                    <polygon points="129,282 169,282 163,316 135,316" fill="#FFFFFF" stroke="#3D5D8E" stroke-width="1.8" stroke-linejoin="round"/>
                    <rect x="125" y="278" width="48" height="8" rx="2" fill="#B7CEFA" stroke="#3D5D8E" stroke-width="1.6"/>
                    <line x1="138" y1="292" x2="152" y2="292" stroke="#8FB2F2" stroke-width="1.6" stroke-linecap="round"/>
                </g>

                <!-- Center Desktop Monitor -->
                <g>
                    <!-- Stand Neck & Base -->
                    <path d="M278 294H324L332 312H270L278 294Z" fill="#FFFFFF" stroke="#3D5D8E" stroke-width="1.8" stroke-linejoin="round"/>
                    <rect x="256" y="311" width="90" height="5" rx="2.5" fill="#FFFFFF" stroke="#3D5D8E" stroke-width="1.8"/>
                    <!-- Outer Monitor Body -->
                    <rect x="184" y="170" width="234" height="126" rx="10" fill="#FFFFFF" stroke="#3D5D8E" stroke-width="2"/>
                    <!-- Blue Screen -->
                    <rect x="192" y="178" width="218" height="98" rx="5" fill="#B6CEFB"/>
                    <!-- Diagonal Screen Glare -->
                    <line x1="252" y1="262" x2="292" y2="222" stroke="#FFFFFF" stroke-width="4" stroke-linecap="round" opacity="0.65"/>
                    <line x1="280" y1="262" x2="306" y2="236" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round" opacity="0.55"/>
                </g>

                <!-- Ladder Leaning on Monitor -->
                <g stroke="#3D5D8E" stroke-width="1.9" stroke-linecap="round">
                    <line x1="201" y1="316" x2="201" y2="218"/>
                    <line x1="227" y1="316" x2="227" y2="218"/>
                    <line x1="201" y1="228" x2="227" y2="228"/>
                    <line x1="201" y1="244" x2="227" y2="244"/>
                    <line x1="201" y1="260" x2="227" y2="260"/>
                    <line x1="201" y1="276" x2="227" y2="276"/>
                    <line x1="201" y1="292" x2="227" y2="292"/>
                    <line x1="201" y1="308" x2="227" y2="308"/>
                </g>

                <!-- Crane Lattice Tower (Right) -->
                <g stroke="#3D5D8E" stroke-width="1.7" stroke-linejoin="round">
                    <!-- Vertical Mast -->
                    <line x1="474" y1="316" x2="474" y2="48"/>
                    <line x1="494" y1="316" x2="494" y2="48"/>
                    <!-- Horizontal Arm (Jib) -->
                    <line x1="364" y1="64" x2="532" y2="64"/>
                    <line x1="364" y1="84" x2="532" y2="84"/>
                    <line x1="364" y1="64" x2="344" y2="84"/>
                    <line x1="344" y1="84" x2="532" y2="84"/>
                    <!-- Top Cap -->
                    <rect x="474" y="48" width="20" height="16"/>
                    <line x1="474" y1="48" x2="494" y2="64"/>
                    <line x1="494" y1="48" x2="474" y2="64"/>

                    <!-- Horizontal Trusses -->
                    <path d="M364 64V84M384 64V84M404 64V84M424 64V84M444 64V84M464 64V84M504 64V84M524 64V84M532 64V84"/>
                    <path d="M364 84L384 64L404 84L424 64L444 84L464 64L474 74"/>
                    <path d="M364 64L384 84L404 64L424 84L444 64L464 84L474 74"/>
                    <path d="M494 64L514 84L532 64"/>
                    <path d="M494 84L514 64L532 84"/>

                    <!-- Mast Trusses -->
                    <path d="M474 96H494M474 118H494M474 140H494M474 162H494M474 184H494M474 206H494M474 228H494M474 250H494M474 272H494M474 294H494"/>
                    <path d="M474 84L494 96L474 118L494 140L474 162L494 184L474 206L494 228L474 250L494 272L474 294L494 316"/>
                    <path d="M494 84L474 96L494 118L474 140L474 140L494 162L474 184L494 206L474 228L494 250L474 272L494 294L474 316"/>
                </g>

                <!-- Trolley & Hanging Framed Image -->
                <rect x="318" y="88" width="84" height="7" rx="2" fill="#B7CEFA"/>
                <g class="crane-load">
                    <!-- Cable -->
                    <line x1="364" y1="95" x2="364" y2="152" stroke="#3D5D8E" stroke-width="1.5"/>
                    <!-- Pulley -->
                    <circle cx="364" cy="156" r="5" fill="#3D5D8E"/>
                    <!-- Hook -->
                    <path d="M364 161C364 168 358 172 356 177C354 182 361 186 364 182" stroke="#3D5D8E" stroke-width="1.8" fill="none" stroke-linecap="round"/>
                    <!-- Tilted Framed Picture -->
                    <g transform="rotate(6 366 212)">
                        <rect x="314" y="182" width="102" height="62" rx="6" fill="#FFFFFF" stroke="#3D5D8E" stroke-width="1.8"/>
                        <rect x="320" y="188" width="90" height="50" rx="3" fill="#B7CEFA"/>
                        <!-- Mountain Shapes -->
                        <polygon points="325,238 354,199 384,238" fill="#FFFFFF" stroke="#3D5D8E" stroke-width="1.4" stroke-linejoin="round"/>
                        <polygon points="366,238 386,214 405,238" fill="#FFFFFF" stroke="#3D5D8E" stroke-width="1.4" stroke-linejoin="round"/>
                        <!-- Sun -->
                        <circle cx="394" cy="200" r="5" fill="#FFFFFF" stroke="#3D5D8E" stroke-width="1.2"/>
                    </g>
                </g>

                <!-- Small Bush & Tree Post next to Crane -->
                <g>
                    <!-- Streetlamp / Soft Tree -->
                    <rect x="441" y="220" width="6" height="96" fill="#3D5D8E"/>
                    <rect x="430" y="206" width="28" height="32" rx="14" fill="#DCE8FC" opacity="0.9"/>
                    <circle cx="444" cy="216" r="2.2" fill="#3D5D8E"/>
                    <line x1="444" y1="220" x2="444" y2="238" stroke="#3D5D8E" stroke-width="1.5"/>
                    <!-- Green Bush -->
                    <path d="M408 316C408 308 415 304 422 308C425 302 436 303 438 311C442 310 446 313 446 316H408Z" fill="#6BE462"/>
                </g>

                <!-- Right Traffic Cone -->
                <g>
                    <polygon points="512,276 520,276 528,314 504,314" fill="#3D5D8E"/>
                    <!-- Light blue stripes -->
                    <polygon points="509.5,286 522.5,286 524,293 508,293" fill="#B7CEFA"/>
                    <polygon points="506.5,300 525.5,300 527,307 505,307" fill="#B7CEFA"/>
                    <rect x="498" y="312" width="36" height="4" rx="1.5" fill="#3D5D8E"/>
                </g>

                <!-- Right Striped Barricade -->
                <g>
                    <!-- Legs -->
                    <rect x="544" y="294" width="6" height="22" fill="#B7CEFA"/>
                    <rect x="572" y="294" width="6" height="22" fill="#B7CEFA"/>
                    <!-- Top Striped Board -->
                    <rect x="536" y="274" width="52" height="20" rx="2" fill="#FFFFFF" stroke="#B7CEFA" stroke-width="2"/>
                    <g fill="#B7CEFA">
                        <polygon points="540,274 548,274 540,294 536,294"/>
                        <polygon points="556,274 564,274 554,294 546,294"/>
                        <polygon points="572,274 580,274 570,294 562,294"/>
                    </g>
                </g>
            </svg>
        </div>

        <h1>We are Under Maintenance.</h1>
        <p class="subtitle">Will be Back Soon!</p>
    </main>
</body>
</html>
