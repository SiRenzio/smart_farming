<?php
/* Brand + field illustration for welcome, sign-in and register screens.
   $authBase is the path prefix to the pages folder. Colours come from auth.css (tokens). */
$authBase = $authBase ?? '';
?>
<aside class="auth-panel">
    <!-- Background: open field with crop rows, drip lines, a soil sensor node and the tank station -->
    <svg class="auth-scene" aria-hidden="true" focusable="false" viewBox="0 0 640 420" preserveAspectRatio="xMidYMax slice">
        <defs>
        <g id="fieldNode" transform="translate(-520 -406)">
            <line class="sc-post" x1="520" y1="336" x2="520" y2="406"/>
            <path class="sc-solar" d="M498 292 l44 -10 l2 10 l-44 10z"/>
            <line class="sc-post-thin" x1="520" y1="296" x2="520" y2="302"/>
            <rect class="sc-box" x="498" y="302" width="44" height="36" rx="5"/>
            <line class="sc-seam" x1="498" y1="312" x2="542" y2="312"/>
            <rect class="sc-panel" x="505" y="318" width="20" height="12" rx="2"/>
            <circle class="sc-led" cx="533" cy="324" r="2.6"/>
            <line class="sc-post-thin" x1="538" y1="302" x2="538" y2="268"/>
            <circle class="sc-led" cx="538" cy="266" r="2.4"/>
            <path class="sc-signal" style="opacity:.9" d="M531 259 A 10 10 0 0 1 545 259"/>
            <path class="sc-signal" style="opacity:.6" d="M526 254 A 17 17 0 0 1 550 254"/>
            <path class="sc-signal" style="opacity:.35" d="M521 249 A 24 24 0 0 1 555 249"/>
            <path class="sc-cable" d="M508 336 C 498 356, 490 366, 483 378"/>
            <!-- 7-in-1 NPK sensor: small box, five pins pushed into the soil -->
            <g transform="translate(-95 0)">
            <ellipse class="sc-dirt" cx="578" cy="402" rx="24" ry="6"/>
            <path class="sc-pins" d="M566 396 v10 M572 396 v11 M578 396 v12 M584 396 v11 M590 396 v10"/>
            <rect class="sc-npk" x="561" y="381" width="34" height="16" rx="3"/>
            <rect class="sc-npk-cap" x="574" y="376" width="8" height="6" rx="1.5"/>
            <text class="sc-npk-text" x="578" y="392" text-anchor="middle">NPK</text>
            </g>
        <clipPath id="scField"><rect x="0" y="214" width="640" height="206"/></clipPath></defs>
        <circle class="sc-sun" cx="500" cy="186" r="26"/>
        <circle class="sc-sun-halo" cx="500" cy="186" r="38"/>
        <path class="sc-hill-far" d="M0 196 C 90 170, 170 178, 250 192 S 420 168, 520 184 S 610 176, 640 180 V 216 H0Z"/>
        <path class="sc-hill" d="M0 206 C 120 190, 220 200, 330 206 S 520 194, 640 200 V 216 H0Z"/>
        <g clip-path="url(#scField)">
        <rect class="sc-field-b" x="0" y="214" width="640" height="206"/>
        <polygon class="sc-field-a" points="120.8,214 140.7,214 -372,420 -456,420"/>
        <polygon class="sc-field-a" points="160.6,214 180.5,214 -204,420 -288,420"/>
        <polygon class="sc-field-a" points="200.4,214 220.4,214 -36,420 -120,420"/>
        <polygon class="sc-field-a" points="240.3,214 260.2,214 132,420 48,420"/>
        <polygon class="sc-field-a" points="280.1,214 300.0,214 300,420 216,420"/>
        <polygon class="sc-field-a" points="319.9,214 339.8,214 468,420 384,420"/>
        <polygon class="sc-field-a" points="359.7,214 379.6,214 636,420 552,420"/>
        <polygon class="sc-field-a" points="399.6,214 419.5,214 804,420 720,420"/>
        <polygon class="sc-field-a" points="439.4,214 459.3,214 972,420 888,420"/>
        <line class="sc-drip" x1="120.2" y1="218" x2="-414.0" y2="420"/>
        <line class="sc-drip" x1="162.5" y1="218" x2="-246.0" y2="420"/>
        <line class="sc-drip" x1="204.8" y1="218" x2="-78.0" y2="420"/>
        <line class="sc-drip" x1="247.1" y1="218" x2="90.0" y2="420"/>
        <line class="sc-drip" x1="289.4" y1="218" x2="258.0" y2="420"/>
        <line class="sc-drip" x1="331.7" y1="218" x2="426.0" y2="420"/>
        <line class="sc-drip" x1="374.0" y1="218" x2="594.0" y2="420"/>
        <line class="sc-drip" x1="416.4" y1="218" x2="762.0" y2="420"/>
        <line class="sc-drip" x1="458.7" y1="218" x2="930.0" y2="420"/>
        <path class="sc-leaf" d="M109.6 222.0 q -2.4 -0.4 -2.8 -2.4 q 2.0 -0.2 2.8 2.4z"/>
        <path class="sc-leaf-2" d="M109.6 222.0 q 2.4 -0.4 2.8 -2.4 q -2.0 -0.2 -2.8 2.4z"/>
        <path class="sc-leaf" d="M93.7 228.0 q -2.5 -0.4 -2.9 -2.5 q 2.1 -0.2 2.9 2.5z"/>
        <path class="sc-leaf-2" d="M93.7 228.0 q 2.5 -0.4 2.9 -2.5 q -2.1 -0.2 -2.9 2.5z"/>
        <path class="sc-leaf" d="M72.8 235.9 q -2.7 -0.4 -3.2 -2.7 q 2.3 -0.2 3.2 2.7z"/>
        <path class="sc-leaf-2" d="M72.8 235.9 q 2.7 -0.4 3.2 -2.7 q -2.3 -0.2 -3.2 2.7z"/>
        <path class="sc-leaf" d="M45.1 246.4 q -3.1 -0.5 -3.5 -3.1 q 2.6 -0.2 3.5 3.1z"/>
        <path class="sc-leaf-2" d="M45.1 246.4 q 3.1 -0.5 3.5 -3.1 q -2.6 -0.2 -3.5 3.1z"/>
        <path class="sc-leaf" d="M8.7 260.2 q -3.5 -0.5 -4.0 -3.5 q 3.0 -0.3 4.0 3.5z"/>
        <path class="sc-leaf-2" d="M8.7 260.2 q 3.5 -0.5 4.0 -3.5 q -3.0 -0.3 -4.0 3.5z"/>
        <path class="sc-leaf" d="M-39.5 278.4 q -4.2 -0.6 -4.9 -4.2 q 3.6 -0.3 4.9 4.2z"/>
        <path class="sc-leaf-2" d="M-39.5 278.4 q 4.2 -0.6 4.9 -4.2 q -3.6 -0.3 -4.9 4.2z"/>
        <path class="sc-leaf" d="M-103.1 302.4 q -5.3 -0.8 -6.1 -5.3 q 4.5 -0.4 6.1 5.3z"/>
        <path class="sc-leaf-2" d="M-103.1 302.4 q 5.3 -0.8 6.1 -5.3 q -4.5 -0.4 -6.1 5.3z"/>
        <path class="sc-leaf" d="M-187.0 334.2 q -7.0 -1.1 -8.1 -7.0 q 5.9 -0.5 8.1 7.0z"/>
        <path class="sc-leaf-2" d="M-187.0 334.2 q 7.0 -1.1 8.1 -7.0 q -5.9 -0.5 -8.1 7.0z"/>
        <path class="sc-leaf" d="M-297.8 376.1 q -9.8 -1.5 -11.3 -9.8 q 8.3 -0.8 11.3 9.8z"/>
        <path class="sc-leaf-2" d="M-297.8 376.1 q 9.8 -1.5 11.3 -9.8 q -8.3 -0.8 -11.3 9.8z"/>
        <path class="sc-leaf" d="M154.4 222.0 q -2.4 -0.4 -2.8 -2.4 q 2.0 -0.2 2.8 2.4z"/>
        <path class="sc-leaf-2" d="M154.4 222.0 q 2.4 -0.4 2.8 -2.4 q -2.0 -0.2 -2.8 2.4z"/>
        <path class="sc-leaf" d="M142.3 228.0 q -2.5 -0.4 -2.9 -2.5 q 2.1 -0.2 2.9 2.5z"/>
        <path class="sc-leaf-2" d="M142.3 228.0 q 2.5 -0.4 2.9 -2.5 q -2.1 -0.2 -2.9 2.5z"/>
        <path class="sc-leaf" d="M126.3 235.9 q -2.7 -0.4 -3.2 -2.7 q 2.3 -0.2 3.2 2.7z"/>
        <path class="sc-leaf-2" d="M126.3 235.9 q 2.7 -0.4 3.2 -2.7 q -2.3 -0.2 -3.2 2.7z"/>
        <path class="sc-leaf" d="M105.1 246.4 q -3.1 -0.5 -3.5 -3.1 q 2.6 -0.2 3.5 3.1z"/>
        <path class="sc-leaf-2" d="M105.1 246.4 q 3.1 -0.5 3.5 -3.1 q -2.6 -0.2 -3.5 3.1z"/>
        <path class="sc-leaf" d="M77.2 260.2 q -3.5 -0.5 -4.0 -3.5 q 3.0 -0.3 4.0 3.5z"/>
        <path class="sc-leaf-2" d="M77.2 260.2 q 3.5 -0.5 4.0 -3.5 q -3.0 -0.3 -4.0 3.5z"/>
        <path class="sc-leaf" d="M40.4 278.4 q -4.2 -0.6 -4.9 -4.2 q 3.6 -0.3 4.9 4.2z"/>
        <path class="sc-leaf-2" d="M40.4 278.4 q 4.2 -0.6 4.9 -4.2 q -3.6 -0.3 -4.9 4.2z"/>
        <path class="sc-leaf" d="M-8.3 302.4 q -5.3 -0.8 -6.1 -5.3 q 4.5 -0.4 6.1 5.3z"/>
        <path class="sc-leaf-2" d="M-8.3 302.4 q 5.3 -0.8 6.1 -5.3 q -4.5 -0.4 -6.1 5.3z"/>
        <path class="sc-leaf" d="M-72.4 334.2 q -7.0 -1.1 -8.1 -7.0 q 5.9 -0.5 8.1 7.0z"/>
        <path class="sc-leaf-2" d="M-72.4 334.2 q 7.0 -1.1 8.1 -7.0 q -5.9 -0.5 -8.1 7.0z"/>
        <path class="sc-leaf" d="M-157.2 376.1 q -9.8 -1.5 -11.3 -9.8 q 8.3 -0.8 11.3 9.8z"/>
        <path class="sc-leaf-2" d="M-157.2 376.1 q 9.8 -1.5 11.3 -9.8 q -8.3 -0.8 -11.3 9.8z"/>
        <path class="sc-leaf" d="M199.2 222.0 q -2.4 -0.4 -2.8 -2.4 q 2.0 -0.2 2.8 2.4z"/>
        <path class="sc-leaf-2" d="M199.2 222.0 q 2.4 -0.4 2.8 -2.4 q -2.0 -0.2 -2.8 2.4z"/>
        <path class="sc-leaf" d="M190.8 228.0 q -2.5 -0.4 -2.9 -2.5 q 2.1 -0.2 2.9 2.5z"/>
        <path class="sc-leaf-2" d="M190.8 228.0 q 2.5 -0.4 2.9 -2.5 q -2.1 -0.2 -2.9 2.5z"/>
        <path class="sc-leaf" d="M179.7 235.9 q -2.7 -0.4 -3.2 -2.7 q 2.3 -0.2 3.2 2.7z"/>
        <path class="sc-leaf-2" d="M179.7 235.9 q 2.7 -0.4 3.2 -2.7 q -2.3 -0.2 -3.2 2.7z"/>
        <path class="sc-leaf" d="M165.1 246.4 q -3.1 -0.5 -3.5 -3.1 q 2.6 -0.2 3.5 3.1z"/>
        <path class="sc-leaf-2" d="M165.1 246.4 q 3.1 -0.5 3.5 -3.1 q -2.6 -0.2 -3.5 3.1z"/>
        <path class="sc-leaf" d="M145.8 260.2 q -3.5 -0.5 -4.0 -3.5 q 3.0 -0.3 4.0 3.5z"/>
        <path class="sc-leaf-2" d="M145.8 260.2 q 3.5 -0.5 4.0 -3.5 q -3.0 -0.3 -4.0 3.5z"/>
        <path class="sc-leaf" d="M120.3 278.4 q -4.2 -0.6 -4.9 -4.2 q 3.6 -0.3 4.9 4.2z"/>
        <path class="sc-leaf-2" d="M120.3 278.4 q 4.2 -0.6 4.9 -4.2 q -3.6 -0.3 -4.9 4.2z"/>
        <path class="sc-leaf" d="M86.6 302.4 q -5.3 -0.8 -6.1 -5.3 q 4.5 -0.4 6.1 5.3z"/>
        <path class="sc-leaf-2" d="M86.6 302.4 q 5.3 -0.8 6.1 -5.3 q -4.5 -0.4 -6.1 5.3z"/>
        <path class="sc-leaf" d="M42.2 334.2 q -7.0 -1.1 -8.1 -7.0 q 5.9 -0.5 8.1 7.0z"/>
        <path class="sc-leaf-2" d="M42.2 334.2 q 7.0 -1.1 8.1 -7.0 q -5.9 -0.5 -8.1 7.0z"/>
        <path class="sc-leaf" d="M-16.5 376.1 q -9.8 -1.5 -11.3 -9.8 q 8.3 -0.8 11.3 9.8z"/>
        <path class="sc-leaf-2" d="M-16.5 376.1 q 9.8 -1.5 11.3 -9.8 q -8.3 -0.8 -11.3 9.8z"/>
        <path class="sc-leaf" d="M244.0 222.0 q -2.4 -0.4 -2.8 -2.4 q 2.0 -0.2 2.8 2.4z"/>
        <path class="sc-leaf-2" d="M244.0 222.0 q 2.4 -0.4 2.8 -2.4 q -2.0 -0.2 -2.8 2.4z"/>
        <path class="sc-leaf" d="M239.3 228.0 q -2.5 -0.4 -2.9 -2.5 q 2.1 -0.2 2.9 2.5z"/>
        <path class="sc-leaf-2" d="M239.3 228.0 q 2.5 -0.4 2.9 -2.5 q -2.1 -0.2 -2.9 2.5z"/>
        <path class="sc-leaf" d="M233.2 235.9 q -2.7 -0.4 -3.2 -2.7 q 2.3 -0.2 3.2 2.7z"/>
        <path class="sc-leaf-2" d="M233.2 235.9 q 2.7 -0.4 3.2 -2.7 q -2.3 -0.2 -3.2 2.7z"/>
        <path class="sc-leaf" d="M225.0 246.4 q -3.1 -0.5 -3.5 -3.1 q 2.6 -0.2 3.5 3.1z"/>
        <path class="sc-leaf-2" d="M225.0 246.4 q 3.1 -0.5 3.5 -3.1 q -2.6 -0.2 -3.5 3.1z"/>
        <path class="sc-leaf" d="M214.3 260.2 q -3.5 -0.5 -4.0 -3.5 q 3.0 -0.3 4.0 3.5z"/>
        <path class="sc-leaf-2" d="M214.3 260.2 q 3.5 -0.5 4.0 -3.5 q -3.0 -0.3 -4.0 3.5z"/>
        <path class="sc-leaf" d="M200.1 278.4 q -4.2 -0.6 -4.9 -4.2 q 3.6 -0.3 4.9 4.2z"/>
        <path class="sc-leaf-2" d="M200.1 278.4 q 4.2 -0.6 4.9 -4.2 q -3.6 -0.3 -4.9 4.2z"/>
        <path class="sc-leaf" d="M181.4 302.4 q -5.3 -0.8 -6.1 -5.3 q 4.5 -0.4 6.1 5.3z"/>
        <path class="sc-leaf-2" d="M181.4 302.4 q 5.3 -0.8 6.1 -5.3 q -4.5 -0.4 -6.1 5.3z"/>
        <path class="sc-leaf" d="M156.8 334.2 q -7.0 -1.1 -8.1 -7.0 q 5.9 -0.5 8.1 7.0z"/>
        <path class="sc-leaf-2" d="M156.8 334.2 q 7.0 -1.1 8.1 -7.0 q -5.9 -0.5 -8.1 7.0z"/>
        <path class="sc-leaf" d="M124.2 376.1 q -9.8 -1.5 -11.3 -9.8 q 8.3 -0.8 11.3 9.8z"/>
        <path class="sc-leaf-2" d="M124.2 376.1 q 9.8 -1.5 11.3 -9.8 q -8.3 -0.8 -11.3 9.8z"/>
        <path class="sc-leaf" d="M288.8 222.0 q -2.4 -0.4 -2.8 -2.4 q 2.0 -0.2 2.8 2.4z"/>
        <path class="sc-leaf-2" d="M288.8 222.0 q 2.4 -0.4 2.8 -2.4 q -2.0 -0.2 -2.8 2.4z"/>
        <path class="sc-leaf" d="M287.9 228.0 q -2.5 -0.4 -2.9 -2.5 q 2.1 -0.2 2.9 2.5z"/>
        <path class="sc-leaf-2" d="M287.9 228.0 q 2.5 -0.4 2.9 -2.5 q -2.1 -0.2 -2.9 2.5z"/>
        <path class="sc-leaf" d="M286.6 235.9 q -2.7 -0.4 -3.2 -2.7 q 2.3 -0.2 3.2 2.7z"/>
        <path class="sc-leaf-2" d="M286.6 235.9 q 2.7 -0.4 3.2 -2.7 q -2.3 -0.2 -3.2 2.7z"/>
        <path class="sc-leaf" d="M285.0 246.4 q -3.1 -0.5 -3.5 -3.1 q 2.6 -0.2 3.5 3.1z"/>
        <path class="sc-leaf-2" d="M285.0 246.4 q 3.1 -0.5 3.5 -3.1 q -2.6 -0.2 -3.5 3.1z"/>
        <path class="sc-leaf" d="M282.9 260.2 q -3.5 -0.5 -4.0 -3.5 q 3.0 -0.3 4.0 3.5z"/>
        <path class="sc-leaf-2" d="M282.9 260.2 q 3.5 -0.5 4.0 -3.5 q -3.0 -0.3 -4.0 3.5z"/>
        <path class="sc-leaf" d="M280.0 278.4 q -4.2 -0.6 -4.9 -4.2 q 3.6 -0.3 4.9 4.2z"/>
        <path class="sc-leaf-2" d="M280.0 278.4 q 4.2 -0.6 4.9 -4.2 q -3.6 -0.3 -4.9 4.2z"/>
        <path class="sc-leaf" d="M276.3 302.4 q -5.3 -0.8 -6.1 -5.3 q 4.5 -0.4 6.1 5.3z"/>
        <path class="sc-leaf-2" d="M276.3 302.4 q 5.3 -0.8 6.1 -5.3 q -4.5 -0.4 -6.1 5.3z"/>
        <path class="sc-leaf" d="M271.4 334.2 q -7.0 -1.1 -8.1 -7.0 q 5.9 -0.5 8.1 7.0z"/>
        <path class="sc-leaf-2" d="M271.4 334.2 q 7.0 -1.1 8.1 -7.0 q -5.9 -0.5 -8.1 7.0z"/>
        <path class="sc-leaf" d="M264.8 376.1 q -9.8 -1.5 -11.3 -9.8 q 8.3 -0.8 11.3 9.8z"/>
        <path class="sc-leaf-2" d="M264.8 376.1 q 9.8 -1.5 11.3 -9.8 q -8.3 -0.8 -11.3 9.8z"/>
        <path class="sc-leaf" d="M333.6 222.0 q -2.4 -0.4 -2.8 -2.4 q 2.0 -0.2 2.8 2.4z"/>
        <path class="sc-leaf-2" d="M333.6 222.0 q 2.4 -0.4 2.8 -2.4 q -2.0 -0.2 -2.8 2.4z"/>
        <path class="sc-leaf" d="M336.4 228.0 q -2.5 -0.4 -2.9 -2.5 q 2.1 -0.2 2.9 2.5z"/>
        <path class="sc-leaf-2" d="M336.4 228.0 q 2.5 -0.4 2.9 -2.5 q -2.1 -0.2 -2.9 2.5z"/>
        <path class="sc-leaf" d="M340.1 235.9 q -2.7 -0.4 -3.2 -2.7 q 2.3 -0.2 3.2 2.7z"/>
        <path class="sc-leaf-2" d="M340.1 235.9 q 2.7 -0.4 3.2 -2.7 q -2.3 -0.2 -3.2 2.7z"/>
        <path class="sc-leaf" d="M345.0 246.4 q -3.1 -0.5 -3.5 -3.1 q 2.6 -0.2 3.5 3.1z"/>
        <path class="sc-leaf-2" d="M345.0 246.4 q 3.1 -0.5 3.5 -3.1 q -2.6 -0.2 -3.5 3.1z"/>
        <path class="sc-leaf" d="M351.4 260.2 q -3.5 -0.5 -4.0 -3.5 q 3.0 -0.3 4.0 3.5z"/>
        <path class="sc-leaf-2" d="M351.4 260.2 q 3.5 -0.5 4.0 -3.5 q -3.0 -0.3 -4.0 3.5z"/>
        <path class="sc-leaf" d="M359.9 278.4 q -4.2 -0.6 -4.9 -4.2 q 3.6 -0.3 4.9 4.2z"/>
        <path class="sc-leaf-2" d="M359.9 278.4 q 4.2 -0.6 4.9 -4.2 q -3.6 -0.3 -4.9 4.2z"/>
        <path class="sc-leaf" d="M371.1 302.4 q -5.3 -0.8 -6.1 -5.3 q 4.5 -0.4 6.1 5.3z"/>
        <path class="sc-leaf-2" d="M371.1 302.4 q 5.3 -0.8 6.1 -5.3 q -4.5 -0.4 -6.1 5.3z"/>
        <path class="sc-leaf" d="M385.9 334.2 q -7.0 -1.1 -8.1 -7.0 q 5.9 -0.5 8.1 7.0z"/>
        <path class="sc-leaf-2" d="M385.9 334.2 q 7.0 -1.1 8.1 -7.0 q -5.9 -0.5 -8.1 7.0z"/>
        <path class="sc-leaf" d="M405.5 376.1 q -9.8 -1.5 -11.3 -9.8 q 8.3 -0.8 11.3 9.8z"/>
        <path class="sc-leaf-2" d="M405.5 376.1 q 9.8 -1.5 11.3 -9.8 q -8.3 -0.8 -11.3 9.8z"/>
        <path class="sc-leaf" d="M378.4 222.0 q -2.4 -0.4 -2.8 -2.4 q 2.0 -0.2 2.8 2.4z"/>
        <path class="sc-leaf-2" d="M378.4 222.0 q 2.4 -0.4 2.8 -2.4 q -2.0 -0.2 -2.8 2.4z"/>
        <path class="sc-leaf" d="M384.9 228.0 q -2.5 -0.4 -2.9 -2.5 q 2.1 -0.2 2.9 2.5z"/>
        <path class="sc-leaf-2" d="M384.9 228.0 q 2.5 -0.4 2.9 -2.5 q -2.1 -0.2 -2.9 2.5z"/>
        <path class="sc-leaf" d="M393.6 235.9 q -2.7 -0.4 -3.2 -2.7 q 2.3 -0.2 3.2 2.7z"/>
        <path class="sc-leaf-2" d="M393.6 235.9 q 2.7 -0.4 3.2 -2.7 q -2.3 -0.2 -3.2 2.7z"/>
        <path class="sc-leaf" d="M404.9 246.4 q -3.1 -0.5 -3.5 -3.1 q 2.6 -0.2 3.5 3.1z"/>
        <path class="sc-leaf-2" d="M404.9 246.4 q 3.1 -0.5 3.5 -3.1 q -2.6 -0.2 -3.5 3.1z"/>
        <path class="sc-leaf" d="M420.0 260.2 q -3.5 -0.5 -4.0 -3.5 q 3.0 -0.3 4.0 3.5z"/>
        <path class="sc-leaf-2" d="M420.0 260.2 q 3.5 -0.5 4.0 -3.5 q -3.0 -0.3 -4.0 3.5z"/>
        <path class="sc-leaf" d="M439.8 278.4 q -4.2 -0.6 -4.9 -4.2 q 3.6 -0.3 4.9 4.2z"/>
        <path class="sc-leaf-2" d="M439.8 278.4 q 4.2 -0.6 4.9 -4.2 q -3.6 -0.3 -4.9 4.2z"/>
        <path class="sc-leaf" d="M466.0 302.4 q -5.3 -0.8 -6.1 -5.3 q 4.5 -0.4 6.1 5.3z"/>
        <path class="sc-leaf-2" d="M466.0 302.4 q 5.3 -0.8 6.1 -5.3 q -4.5 -0.4 -6.1 5.3z"/>
        <path class="sc-leaf" d="M500.5 334.2 q -7.0 -1.1 -8.1 -7.0 q 5.9 -0.5 8.1 7.0z"/>
        <path class="sc-leaf-2" d="M500.5 334.2 q 7.0 -1.1 8.1 -7.0 q -5.9 -0.5 -8.1 7.0z"/>
        <path class="sc-leaf" d="M546.2 376.1 q -9.8 -1.5 -11.3 -9.8 q 8.3 -0.8 11.3 9.8z"/>
        <path class="sc-leaf-2" d="M546.2 376.1 q 9.8 -1.5 11.3 -9.8 q -8.3 -0.8 -11.3 9.8z"/>
        <path class="sc-leaf" d="M423.2 222.0 q -2.4 -0.4 -2.8 -2.4 q 2.0 -0.2 2.8 2.4z"/>
        <path class="sc-leaf-2" d="M423.2 222.0 q 2.4 -0.4 2.8 -2.4 q -2.0 -0.2 -2.8 2.4z"/>
        <path class="sc-leaf" d="M433.5 228.0 q -2.5 -0.4 -2.9 -2.5 q 2.1 -0.2 2.9 2.5z"/>
        <path class="sc-leaf-2" d="M433.5 228.0 q 2.5 -0.4 2.9 -2.5 q -2.1 -0.2 -2.9 2.5z"/>
        <path class="sc-leaf" d="M447.0 235.9 q -2.7 -0.4 -3.2 -2.7 q 2.3 -0.2 3.2 2.7z"/>
        <path class="sc-leaf-2" d="M447.0 235.9 q 2.7 -0.4 3.2 -2.7 q -2.3 -0.2 -3.2 2.7z"/>
        <path class="sc-leaf" d="M464.9 246.4 q -3.1 -0.5 -3.5 -3.1 q 2.6 -0.2 3.5 3.1z"/>
        <path class="sc-leaf-2" d="M464.9 246.4 q 3.1 -0.5 3.5 -3.1 q -2.6 -0.2 -3.5 3.1z"/>
        <path class="sc-leaf" d="M488.5 260.2 q -3.5 -0.5 -4.0 -3.5 q 3.0 -0.3 4.0 3.5z"/>
        <path class="sc-leaf-2" d="M488.5 260.2 q 3.5 -0.5 4.0 -3.5 q -3.0 -0.3 -4.0 3.5z"/>
        <path class="sc-leaf" d="M519.7 278.4 q -4.2 -0.6 -4.9 -4.2 q 3.6 -0.3 4.9 4.2z"/>
        <path class="sc-leaf-2" d="M519.7 278.4 q 4.2 -0.6 4.9 -4.2 q -3.6 -0.3 -4.9 4.2z"/>
        <path class="sc-leaf" d="M560.8 302.4 q -5.3 -0.8 -6.1 -5.3 q 4.5 -0.4 6.1 5.3z"/>
        <path class="sc-leaf-2" d="M560.8 302.4 q 5.3 -0.8 6.1 -5.3 q -4.5 -0.4 -6.1 5.3z"/>
        <path class="sc-leaf" d="M615.1 334.2 q -7.0 -1.1 -8.1 -7.0 q 5.9 -0.5 8.1 7.0z"/>
        <path class="sc-leaf-2" d="M615.1 334.2 q 7.0 -1.1 8.1 -7.0 q -5.9 -0.5 -8.1 7.0z"/>
        <path class="sc-leaf" d="M686.8 376.1 q -9.8 -1.5 -11.3 -9.8 q 8.3 -0.8 11.3 9.8z"/>
        <path class="sc-leaf-2" d="M686.8 376.1 q 9.8 -1.5 11.3 -9.8 q -8.3 -0.8 -11.3 9.8z"/>
        <path class="sc-leaf" d="M468.0 222.0 q -2.4 -0.4 -2.8 -2.4 q 2.0 -0.2 2.8 2.4z"/>
        <path class="sc-leaf-2" d="M468.0 222.0 q 2.4 -0.4 2.8 -2.4 q -2.0 -0.2 -2.8 2.4z"/>
        <path class="sc-leaf" d="M482.0 228.0 q -2.5 -0.4 -2.9 -2.5 q 2.1 -0.2 2.9 2.5z"/>
        <path class="sc-leaf-2" d="M482.0 228.0 q 2.5 -0.4 2.9 -2.5 q -2.1 -0.2 -2.9 2.5z"/>
        <path class="sc-leaf" d="M500.5 235.9 q -2.7 -0.4 -3.2 -2.7 q 2.3 -0.2 3.2 2.7z"/>
        <path class="sc-leaf-2" d="M500.5 235.9 q 2.7 -0.4 3.2 -2.7 q -2.3 -0.2 -3.2 2.7z"/>
        <path class="sc-leaf" d="M524.9 246.4 q -3.1 -0.5 -3.5 -3.1 q 2.6 -0.2 3.5 3.1z"/>
        <path class="sc-leaf-2" d="M524.9 246.4 q 3.1 -0.5 3.5 -3.1 q -2.6 -0.2 -3.5 3.1z"/>
        <path class="sc-leaf" d="M557.1 260.2 q -3.5 -0.5 -4.0 -3.5 q 3.0 -0.3 4.0 3.5z"/>
        <path class="sc-leaf-2" d="M557.1 260.2 q 3.5 -0.5 4.0 -3.5 q -3.0 -0.3 -4.0 3.5z"/>
        <path class="sc-leaf" d="M599.6 278.4 q -4.2 -0.6 -4.9 -4.2 q 3.6 -0.3 4.9 4.2z"/>
        <path class="sc-leaf-2" d="M599.6 278.4 q 4.2 -0.6 4.9 -4.2 q -3.6 -0.3 -4.9 4.2z"/>
        <path class="sc-leaf" d="M655.7 302.4 q -5.3 -0.8 -6.1 -5.3 q 4.5 -0.4 6.1 5.3z"/>
        <path class="sc-leaf-2" d="M655.7 302.4 q 5.3 -0.8 6.1 -5.3 q -4.5 -0.4 -6.1 5.3z"/>
        <path class="sc-leaf" d="M729.7 334.2 q -7.0 -1.1 -8.1 -7.0 q 5.9 -0.5 8.1 7.0z"/>
        <path class="sc-leaf-2" d="M729.7 334.2 q 7.0 -1.1 8.1 -7.0 q -5.9 -0.5 -8.1 7.0z"/>
        <path class="sc-leaf" d="M827.5 376.1 q -9.8 -1.5 -11.3 -9.8 q 8.3 -0.8 11.3 9.8z"/>
        <path class="sc-leaf-2" d="M827.5 376.1 q 9.8 -1.5 11.3 -9.8 q -8.3 -0.8 -11.3 9.8z"/>
        </g>
        <!-- Tank station: elevated tanks, refill pump, solenoid valves, flow sensor -->
        <!-- tank station: far end of the field, left corner -->
        <g transform="translate(-96 109) scale(0.42)">
        <g transform="translate(-96 0)">
        <g class="sc-station">
            <rect class="sc-pad" x="462" y="262" width="168" height="8" rx="2"/>
            <line class="sc-leg" x1="476" y1="240" x2="476" y2="262"/>
            <line class="sc-leg" x1="612" y1="240" x2="612" y2="262"/>
            <line class="sc-brace" x1="476" y1="262" x2="612" y2="240"/>
            <rect class="sc-deck" x="470" y="236" width="148" height="5" rx="1.5"/>
            <!-- refill header from the pump into each tank lid -->
            <polyline class="sc-pipe sc-pipe-thin" points="622,252 622,164 497,164 497,171"/>
            <line class="sc-pipe sc-pipe-thin" x1="543" y1="164" x2="543" y2="171"/>
            <line class="sc-pipe sc-pipe-thin" x1="589" y1="164" x2="589" y2="171"/>
            
            <!-- Tank 1 -->
            <rect class="sc-tank" x="478" y="176" width="38" height="60" rx="7"/>
            <rect class="sc-water" x="481" y="201.0" width="32" height="32.0" rx="4"/>
            <line class="sc-water-line" x1="481" y1="201.0" x2="513" y2="201.0"/>
            <line class="sc-rib" x1="478" y1="190" x2="516" y2="190"/>
            <line class="sc-rib" x1="478" y1="224" x2="516" y2="224"/>
            <rect class="sc-lid" x="490.0" y="171" width="14" height="6" rx="2"/>
            <rect class="sc-plate" x="488.0" y="195" width="18" height="11" rx="2"/>
            <text class="sc-plate-text" x="497.0" y="203.5" text-anchor="middle">T1</text>
            <line class="sc-pipe sc-pipe-thin" x1="497.0" y1="236" x2="497.0" y2="254"/>
            <rect class="sc-coil" x="492.0" y="238" width="10" height="8" rx="1.5"/>
            <path class="sc-valve" d="M490.0 246 l14 8 v-8 l-14 8z"/>
            <!-- Tank 2 -->
            <rect class="sc-tank" x="524" y="176" width="38" height="60" rx="7"/>
            <rect class="sc-water" x="527" y="192.0" width="32" height="41.0" rx="4"/>
            <line class="sc-water-line" x1="527" y1="192.0" x2="559" y2="192.0"/>
            <line class="sc-rib" x1="524" y1="190" x2="562" y2="190"/>
            <line class="sc-rib" x1="524" y1="224" x2="562" y2="224"/>
            <rect class="sc-lid" x="536.0" y="171" width="14" height="6" rx="2"/>
            <rect class="sc-plate" x="534.0" y="195" width="18" height="11" rx="2"/>
            <text class="sc-plate-text" x="543.0" y="203.5" text-anchor="middle">T2</text>
            <line class="sc-pipe sc-pipe-thin" x1="543.0" y1="236" x2="543.0" y2="254"/>
            <rect class="sc-coil sc-coil-on" x="538.0" y="238" width="10" height="8" rx="1.5"/>
            <path class="sc-valve sc-valve-on" d="M536.0 246 l14 8 v-8 l-14 8z"/>
            <!-- Tank 3 -->
            <rect class="sc-tank" x="570" y="176" width="38" height="60" rx="7"/>
            <rect class="sc-water" x="573" y="211.0" width="32" height="22.0" rx="4"/>
            <line class="sc-water-line" x1="573" y1="211.0" x2="605" y2="211.0"/>
            <line class="sc-rib" x1="570" y1="190" x2="608" y2="190"/>
            <line class="sc-rib" x1="570" y1="224" x2="608" y2="224"/>
            <rect class="sc-lid" x="582.0" y="171" width="14" height="6" rx="2"/>
            <rect class="sc-plate" x="580.0" y="195" width="18" height="11" rx="2"/>
            <text class="sc-plate-text" x="589.0" y="203.5" text-anchor="middle">T3</text>
            <line class="sc-pipe sc-pipe-thin" x1="589.0" y1="236" x2="589.0" y2="254"/>
            <rect class="sc-coil" x="584.0" y="238" width="10" height="8" rx="1.5"/>
            <path class="sc-valve" d="M582.0 246 l14 8 v-8 l-14 8z"/>
            <!-- manifold under the valves -->
            <line class="sc-pipe sc-pipe-thin" x1="497" y1="254" x2="589" y2="254"/>
            <!-- pump on the pad -->
            <rect class="sc-pump-body" x="610" y="248" width="26" height="14" rx="3"/>
            <circle class="sc-pump-motor" cx="616" cy="255" r="5"/>
            <circle class="sc-pump-dot" cx="616" cy="255" r="1.8"/>
            <!-- controller box on the left leg -->
            <rect class="sc-ctrl" x="452" y="206" width="20" height="26" rx="3"/>
            <circle class="sc-led" cx="462" cy="214" r="2"/>
            <line class="sc-post-thin" x1="468" y1="206" x2="468" y2="194"/>
        </g>
        <!-- main line: manifold → flow sensor → header along the field -->
        <polyline class="sc-pipe" points="497,254 470,254 446,254"/>
        <rect class="sc-flow" x="430" y="248" width="16" height="12" rx="3"/>
        <path class="sc-flow-arrow" d="M434 254 h8 m-3 -3 l3 3 l-3 3"/>
        </g>
        </g>
        <!-- Three field nodes (ESP32 + 7-in-1 NPK probe), far to near -->
        <use href="#fieldNode" class="sc-node" transform="translate(336 268) scale(0.36)"/>
        <use href="#fieldNode" class="sc-node" transform="translate(196 322) scale(0.6)"/>
        <use href="#fieldNode" class="sc-node" transform="translate(574 408)"/>
        </g>
    </svg>

    <div class="auth-panel-inner">
        <a href="<?= $authBase ?>login.php" class="auth-brand" tabindex="-1">
            <span class="brand-mark"><i class="fas fa-seedling" aria-hidden="true"></i></span>
            <span class="wordmark" translate="no"><b>Smart</b> <em>Farming</em></span>
        </a>

        <div class="auth-panel-copy">
            <h2><b>Autonomous fertigation</b> <em>for the open field.</em></h2>
            <p>Soil sensors read the field. Tanks, pumps and valves water and feed it. You watch it all from one dashboard.</p>
            <ul class="ap-chips">
                <li><i class="fas fa-microchip" aria-hidden="true"></i> Soil NPK sensing</li>
                <li><i class="fas fa-arrows-rotate" aria-hidden="true"></i> Automatic tank refill</li>
                <li><i class="fas fa-faucet-drip" aria-hidden="true"></i> Valve-controlled watering</li>
            </ul>
        </div>

        <p class="ap-study">Smart, Sustainable, and Energy-Efficient Farming System: Design and Development of an Autonomous and Sustainable Fertigation System for Open Field</p>
    </div>
</aside>
