<?php
include 'header.php'
?>
<style id="styled-elements">
    :root {
        --primary-dark: 64, 64, 64;
        --primary-dark-hex: #404040;
        --primary: 33, 91, 51;
        --primary-light: 183, 204, 175;
        --primary-light-hex: #b7ccaf;
        --accent2: 191, 76, 80;
        --accent2-hex: #bf4c50;
        --accent1: 0, 92, 129;
        --accent1-hex: #005c81;
        --mobile-bar: 206, 206, 207;
        --mobile-bar-hex: #cececf;
        --content: 0, 0, 0;
        --content-hex: #000000;
        --accent3: 245, 245, 245;
        --accent3-hex: #f5f5f5;
        --accent1-light: 121, 174, 195;
        --accent1-light-hex: #79aec3;
        --primary-medium: 13, 100, 36;
        --primary-medium-hex: #0d6424;
        --white: 255, 255, 255;
        --white-hex: #FFFFFF;
        --black: 0, 0, 0;
        --black-hex: #000000;
        --heading-font: 'Poppins', serif;
        --subtitle-font: 'Poppins', serif;
        --content-font: 'Poppins', sans-serif;
        --typekit-font: 'ff-tisa-web-pro', serif;
    }
</style>

<style>
    html,
    body,
    div,
    span,
    applet,
    object,
    iframe,
    h1,
    h2,
    h3,
    h4,
    h5,
    h6,
    p,
    blockquote,
    pre,
    a,
    abbr,
    acronym,
    address,
    big,
    cite,
    code,
    del,
    dfn,
    em,
    img,
    ins,
    kbd,
    q,
    s,
    samp,
    small,
    strike,
    strong,
    sub,
    sup,
    tt,
    var,
    b,
    u,
    i,
    center,
    dl,
    dt,
    dd,
    ol,
    ul,
    li,
    fieldset,
    form,
    label,
    legend,
    table,
    caption,
    tbody,
    tfoot,
    thead,
    tr,
    th,
    td,
    article,
    aside,
    canvas,
    details,
    embed,
    figure,
    figcaption,
    footer,
    header,
    hgroup,
    menu,
    nav,
    output,
    ruby,
    section,
    summary,
    time,
    mark,
    audio,
    video {
        margin: 0;
        padding: 0;
        border: 0;
        font-size: 100%;
        font: inherit;
        vertical-align: baseline
    }

    a {
        color: inherit
    }

    article,
    aside,
    details,
    figcaption,
    figure,
    footer,
    header,
    hgroup,
    menu,
    nav,
    section {
        display: block
    }

    body {
        line-height: 1
    }

    blockquote,
    q {
        quotes: none
    }

    blockquote:before,
    blockquote:after,
    q:before,
    q:after {
        content: '';
        content: none
    }

    table {
        border-collapse: collapse;
        border-spacing: 0
    }

    button {
        border: 0;
        font-size: 1em;
        cursor: pointer;
        background-color: #f1f1f1;
        color: #000
    }

    html {
        font-family: var(--content-font);
        font-size: 16px;
        line-height: 1.5;
        scroll-behavior: smooth
    }

    body {
        position: relative;
        display: block;
        min-width: 320px;
        margin: 0;
        padding: 0;
        background-color: #fff;
        color: var(--content-hex);
        line-height: 1.5
    }

    @media screen and (max-width:950px) {
        body {
            overflow-x: hidden
        }
    }

    * {
        box-sizing: border-box
    }

    button {
        margin: 0;
        padding: 0;
        background-image: none;
        background-color: transparent;
        color: inherit;
        font-family: var(--content-font)
    }

    #wrapper {
        width: 100%;
        max-width: 100%;
        overflow: hidden
    }

    .width-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 3em
    }

    @media screen and (max-width:1000px) {
        .width-container {
            padding: 0 2em
        }
    }

    @media screen and (max-width:700px) {
        .width-container {
            padding: 0 1em
        }
    }

    img {
        max-width: 100%;
        height: auto
    }

    section {
        padding: 60px 0;
    }

    @media screen and (max-width:500px) {
        section {
            padding: 3em 0
        }
    }

    .content-container h2,
    .content-container h3,
    .content-container h4,
    .content-container h5 {
        margin: 0;
        color: #0095a3;
        font-family: var(--heading-font)
    }

    .content-container h2+*,
    .content-container h3+*,
    .content-container h4+*,
    .content-container h5+* {
        margin-top: 1rem
    }

    .content-container h2 {
        font-size: 2.5em;
        line-height: 1.25
    }

    .content-container h3 {
        font-size: 1.5em;
        line-height: 1.25
    }

    .content-container h4 {
        font-size: 1.25em;
        line-height: 1.25
    }

    .content-container h5 {
        font-size: 1em;
        line-height: 1.5
    }

    .content-container p {
        font-size: 1em;
        line-height: 1.5em;
        font-weight: 400
    }

    .content-container p+* {
        margin-top: 1em
    }

    .content-container blockquote,
    .content-container q {
        page-break-inside: avoid;
        -moz-column-break-inside: avoid;
        break-inside: avoid;
        display: block;
        width: 80%;
        margin: 1em auto;
        padding: 1.25em;
        background-color: var(--primary-light-hex);
        font-size: 1.5em;
        line-height: 1.25;
        font-style: italic;
        quotes: none
    }

    .content-container strong,
    .content-container b {
        font-weight: 600
    }

    .content-container em {
        font-style: italic
    }

    .content-container small {
        font-size: .75em
    }

    .content-container a:not(.btn) {
        font-weight: 600;
        border-bottom: 1px dotted;
        text-decoration: none;
        color: var(--accent1-hex)
    }

    .content-container a:not(.btn):hover,
    .content-container a:not(.btn):focus {
        border-bottom: 1px solid
    }

    .content-container ul {
        position: relative;
        padding: 0;
        box-sizing: border-box;
        list-style: none
    }

    .content-container ul li {
        position: relative;
        padding-left: 1.25em;
        page-break-inside: avoid;
        -moz-column-break-inside: avoid;
        break-inside: avoid-column
    }

    .content-container ul li::before {
        content: "";
        position: absolute;
        display: block;
        mask-position: center;
        mask-size: contain;
        mask-repeat: no-repeat;
        -webkit-mask-position: center;
        -webkit-mask-size: contain;
        -webkit-mask-repeat: no-repeat;
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/angle-right.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/angle-right.svg");
        left: 0;
        top: .25em;
        width: 1em;
        height: 1em;
        background-color: #0095a3
    }

    .content-container ul li+li {
        margin-top: .5em
    }

    .content-container ul ul,
    .content-container ul ol {
        margin-top: 1em
    }

    .content-container ul ul+li,
    .content-container ul ol+li {
        margin-top: .5em
    }

    .content-container ul ol {
        position: relative;
        padding: 0;
        box-sizing: border-box;
        list-style: none;
        counter-reset: li2;
        padding-left: 1.5em
    }

    .content-container ul ol:first-of-type {
        counter-reset: li2
    }

    .content-container ul ol>li {
        position: relative;
        padding-left: 1.75em;
        page-break-inside: avoid;
        -moz-column-break-inside: avoid;
        break-inside: avoid-column;
        counter-increment: li2
    }

    .content-container ul ol>li::before {
        content: "";
        position: absolute;
        display: block;
        content: counter(li2) ".";
        left: 0;
        top: 0;
        width: 1em;
        height: 1em;
        color: #333
    }

    .content-container ul ol>li+li {
        margin-top: 1em
    }

    .content-container ul ul {
        padding-left: 1.5em
    }

    .content-container ul+* {
        margin-top: 1em
    }

    .content-container ol {
        position: relative;
        padding: 0;
        box-sizing: border-box;
        list-style: none
    }

    .content-container ol:first-of-type {
        counter-reset: li
    }

    .content-container ol[start] {
        counter-reset: li 0
    }

    .content-container ol>li {
        position: relative;
        padding-left: 1.25em;
        page-break-inside: avoid;
        -moz-column-break-inside: avoid;
        break-inside: avoid-column;
        counter-increment: li
    }

    .content-container ol>li::before {
        content: "";
        position: absolute;
        display: block;
        content: counter(li) ".";
        left: 0;
        top: 0;
        width: 1em;
        height: 1em;
        color: #0095a3
    }

    .content-container ol>li+li {
        margin-top: .5em
    }

    .content-container ol ul,
    .content-container ol ol {
        margin-top: 1em
    }

    .content-container ol ul+li,
    .content-container ol ol+li {
        margin-top: .5em
    }

    .content-container ol ol {
        position: relative;
        padding: 0;
        box-sizing: border-box;
        list-style: none;
        counter-reset: li2;
        padding-left: 1.5em
    }

    .content-container ol ol:first-of-type {
        counter-reset: li2
    }

    .content-container ol ol>li {
        position: relative;
        padding-left: 1.75em;
        page-break-inside: avoid;
        -moz-column-break-inside: avoid;
        break-inside: avoid-column;
        counter-increment: li2
    }

    .content-container ol ol>li::before {
        content: "";
        position: absolute;
        display: block;
        content: counter(li2) ".";
        left: 0;
        top: 0;
        width: 1em;
        height: 1em;
        color: #333
    }

    .content-container ol ol>li+li {
        margin-top: 1em
    }

    .content-container ol ul {
        position: relative;
        padding: 0;
        box-sizing: border-box;
        list-style: none;
        padding-left: 1.5em
    }

    .content-container ol ul li {
        position: relative;
        padding-left: 1.25em;
        page-break-inside: avoid;
        -moz-column-break-inside: avoid;
        break-inside: avoid-column
    }

    .content-container ol ul li::before {
        content: "";
        position: absolute;
        display: block;
        mask-position: center;
        mask-size: contain;
        mask-repeat: no-repeat;
        -webkit-mask-position: center;
        -webkit-mask-size: contain;
        -webkit-mask-repeat: no-repeat;
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/angle-right.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/angle-right.svg");
        left: 0;
        top: .25em;
        width: 1em;
        height: 1em;
        background-color: #0095a3
    }

    .content-container ol ul li+li {
        margin-top: .5em
    }

    .content-container ol ul ul,
    .content-container ol ul ol {
        margin-top: 1em
    }

    .content-container ol ul ul+li,
    .content-container ol ul ol+li {
        margin-top: .5em
    }

    .content-container ol+* {
        margin-top: 1em
    }

    .content-container figure img {
        display: block
    }

    .content-container figure figcaption {
        background-color: var(--primary-light-hex)
    }

    .content-container figure a {
        position: relative;
        display: block;
        border-bottom: 0 !important
    }

    .content-container figure a::before {
        content: "";
        position: absolute;
        display: block;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: #0095a3;
        opacity: 0;
        transition: opacity 300ms ease;
        mix-blend-mode: multiply
    }

    .content-container figure a:hover::before,
    .content-container figure a:focus::before {
        opacity: 1
    }

    .content-container table {
        border-radius: 5px;
        width: 100%;
        background-color: var(--accent3-hex);
        overflow: hidden
    }

    .content-container table thead {
        background-color: var(--accent1-hex);
        color: #fff;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .1em
    }

    .content-container table th {
        padding: .75em;
        text-align: left;
        vertical-align: middle
    }

    .content-container table td {
        padding: .85em
    }

    .content-container table tr {
        border-bottom: 4px solid #fff
    }

    .content-container+.btn-wrapper,
    .content-container+.buttons-container {
        margin-top: 1.5em
    }

    sup {
        vertical-align: super;
        font-size: smaller
    }

    .section-title {
        color: #0095a3;
        font-family: var(--heading-font);
        line-height: 1.25;
        font-size: 2.5em
    }

    @media screen and (max-width:900px) {
        .section-title {
            font-size: 2.25em
        }
    }

    @media screen and (max-width:600px) {
        .section-title {
            font-size: 1.75em
        }
    }

    .section-title strong,
    .section-title b {
        font-weight: 700
    }

    .section-title em {
        font-style: italic
    }

    .section-title+.section-subtitle,
    .section-title+.content-container,
    .section-title+.text-area {
        margin-top: 1em
    }

    .section-title+.buttons-container {
        margin-top: 1.5em
    }

    .section-title.large {
        font-family: var(--typekit-font);
        font-size: 2.1875em;
        font-weight: 700
    }

    @media screen and (max-width:1400px) {
        .section-title.large {
            font-size: calc(24px + 11 * ((100vw - 320px) / 1080))
        }
    }

    .section-title.large strong {
        display: block;
        font-size: 2.2857em;
        line-height: 1
    }

    @media screen and (max-width:600px) {
        .section-title.large strong {
            font-size: 2em
        }
    }

    .section-title.medium {
        font-size: 3.125em;
        text-shadow: 0 5px 10px rgba(var(--primary), 0.3);
        line-height: 1.15
    }

    @media screen and (max-width:600px) {
        .section-title.medium {
            font-size: 2.5em
        }
    }

    .section-title.small {
        font-size: 1.875em
    }

    @media screen and (max-width:600px) {
        .section-title.small {
            font-size: 1.5em
        }
    }

    .section-title.small strong {
        font-weight: 600
    }

    .section-title.x-small {
        font-size: 1.5625em;
        line-height: 1.15
    }

    @media screen and (max-width:600px) {
        .section-title.x-small {
            font-size: 1.25em
        }
    }

    .section-title.x-small strong,
    .section-title.x-small b {
        font-weight: 600
    }

    .section-title[data-line] {
        position: relative;
        padding-left: 2rem
    }

    .section-title[data-line]::before {
        content: "";
        position: absolute;
        display: block;
        left: 0;
        top: calc(0.5em + 1px);
        width: 1.5rem;
        height: 2px;
        background-color: currentColor
    }

    .section-subtitle {
        color: #0095a3;
        font-size: 1.25em;
        font-family: var(--subtitle-font);
        line-height: 1.25
    }

    .high-contrast .section-subtitle {
        color: #0095a3
    }

    .section-subtitle strong,
    .section-subtitle b {
        font-weight: 600
    }

    .section-subtitle em {
        font-style: italic
    }

    .section-subtitle+.content-container,
    .section-subtitle+.buttons-container {
        margin-top: 1rem
    }

    .primary-overlay {
        position: relative;
        z-index: 0
    }

    .primary-overlay::before {
        content: "";
        position: absolute;
        display: block;
        left: 0;
        top: 0;
        z-index: -1;
        width: 100%;
        height: 100%;
        background-image: linear-gradient(to right, rgba(var(--primary-medium), 0.05) 0, rgba(255, 255, 255, 0) 100%)
    }

    .js-lazy-load,
    [data-lazy-load="true"] {
        opacity: 0;
        transition: opacity 300ms ease;
        transition-delay: 300ms
    }

    .js-lazy-load[data-loaded="true"],
    [data-lazy-load="true"][data-loaded="true"] {
        opacity: 1
    }

    .contrast-switcher {
        display: flex;
        align-items: center
    }

    .contrast-switcher input {
        font-family: var(--content-font);
        font-size: 1em;
        opacity: 0;
        width: 0;
        height: 0
    }

    .contrast-switcher input:checked+.slider {
        background-color: #333;
        border-color: #333
    }

    .contrast-switcher input:focus+.slider {
        border-color: #737373
    }

    .contrast-switcher input:checked+.slider:before {
        left: 100%;
        transform: translate(-100%, 0)
    }

    .contrast-switcher .switch {
        position: relative;
        display: inline-block;
        height: calc(1em + 4px);
        width: 2em;
        margin-left: .5em;
        border-radius: 1em
    }

    .contrast-switcher .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        border-radius: 1em;
        background-color: var(--primary-light-hex);
        border: 2px solid var(--primary-light-hex)
    }

    .contrast-switcher .slider::before {
        content: "";
        position: absolute;
        display: block;
        height: 1em;
        width: 1em;
        left: 0;
        bottom: 0;
        background-color: #fff;
        border-radius: 50%
    }

    .buttons-container {
        margin: 0 -1em -1em 0
    }

    .buttons-container .btn {
        margin: 0 1em 1em 0
    }

    .btn {
        position: relative;
        display: inline-block;
        box-shadow: 0 10px 20px 0 rgba(64, 64, 64, 0.4);
        border: 3px solid var(--accent1-hex);
        padding: .65em 1.5em;
        background-color: var(--accent1-hex);
        color: #fff;
        font-size: 1em;
        font-weight: 600;
        line-height: 1.25;
        text-align: center;
        text-decoration: none;
        text-transform: uppercase;
        letter-spacing: .1em;
        overflow: hidden;
        transition: all 350ms ease
    }

    .btn::before,
    .btn::after {
        content: "";
        position: absolute;
        display: block;
        top: 50%;
        border-top: 2px solid #fff;
        border-bottom: 2px solid #fff;
        width: .25em;
        height: calc(100% - .5em);
        transform: translate(0, -50%);
        opacity: 0;
        transition: opacity 250ms ease
    }

    .btn::before {
        left: .25em;
        border-left: 2px solid #fff
    }

    .btn::after {
        right: .25em;
        border-right: 2px solid #fff
    }

    .master-btn-rounded .btn {
        border-radius: 8px
    }

    .master-btn-rounded .btn::before {
        border-radius: 4px 0 0 4px
    }

    .master-btn-rounded .btn::after {
        border-radius: 0 4px 4px 0
    }

    .master-btn-pill .btn {
        border-radius: 40px
    }

    .master-btn-pill .btn::before {
        content: "";
        position: absolute;
        display: block;
        left: 50%;
        top: 50%;
        border-top: 0;
        border-right: 3px solid currentColor;
        border-bottom: 0;
        border-left: 3px solid currentColor;
        border-radius: 40px;
        width: calc(100% + 2em);
        height: calc(100% - .5em);
        opacity: 0;
        transform: translate(-50%, -50%);
        transition: all 300ms ease-out
    }

    .master-btn-pill .btn::after {
        display: none
    }

    .btn strong,
    .btn b {
        font-weight: 700
    }

    .btn em {
        font-style: italic
    }

    .btn:hover,
    .btn:focus {
        box-shadow: none
    }

    .btn:hover::before,
    .btn:hover::after,
    .btn:focus::before,
    .btn:focus::after {
        width: calc(100% - 1em);
        opacity: .95
    }

    .master-btn-outlined .btn {
        background-color: transparent;
        color: var(--accent1-hex)
    }

    .master-btn-outlined .btn:hover,
    .master-btn-outlined .btn:focus {
        background-color: var(--accent1-hex);
        color: #fff
    }

    .carousel-control {
        position: relative;
        z-index: 2;
        border-radius: 50%;
        width: 3em;
        height: 3em;
        color: #0095a3;
        transition: all 300ms ease
    }

    .carousel-control::after {
        content: "";
        position: absolute;
        display: block;
        border-color: currentColor;
        border-style: solid;
        border-width: 2px 2px 0 0;
        left: 44%;
        top: 50%;
        width: .875em;
        height: .875em;
        pointer-events: none;
        transform: translate(-50%, -50%) rotate(45deg)
    }

    .carousel-control.prev::after {
        left: 57%;
        border-width: 0 0 2px 2px
    }

    .play-btn {
        position: relative;
        box-shadow: 0 10px 20px 0 rgba(64, 64, 64, 0.2);
        border-radius: 50%;
        width: 4em;
        height: 4em;
        background-color: #fff;
        color: var(--accent1-hex);
        transition: all 300ms ease
    }

    .play-btn::before {
        content: "";
        position: absolute;
        display: block;
        mask-position: center;
        mask-size: contain;
        mask-repeat: no-repeat;
        -webkit-mask-position: center;
        -webkit-mask-size: contain;
        -webkit-mask-repeat: no-repeat;
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-play.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-play.svg");
        left: 50%;
        top: 50%;
        width: .875em;
        height: .875em;
        background-color: currentColor;
        transform: translate(-50%, -50%)
    }

    .play-btn:hover,
    .play-btn:focus {
        background-color: var(--accent1-hex);
        color: #fff
    }

    .page-wrapper {
        position: relative;
        background-color: #fff
    }

    .hidden {
        display: none
    }

    .text-center {
        text-align: center
    }

    .focus-mouse {
        -webkit-tap-highlight-color: rgba(255, 255, 255, 0);
        -webkit-focus-ring-color: rgba(255, 255, 255, 0);
        outline: 0
    }

    .grid-container {
        display: grid
    }

    .text-area strong,
    .text-area b {
        font-weight: 600
    }

    .text-area em {
        font-style: italic
    }

    .text-area+.btn-wrapper,
    .text-area+.buttons-container {
        margin-top: 1.5em
    }

    .simplewys strong,
    .simplewys b {
        font-weight: 600
    }

    .simplewys em {
        font-style: italic
    }

    .image-pos-absolute {
        position: absolute;
        left: 0;
        top: 0;
        display: block;
        width: 100%;
        height: 100%;
        -o-object-fit: cover;
        object-fit: cover
    }

    .bg-image {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover
    }

    .card-overlay {
        position: relative
    }

    .card-overlay::after {
        content: "";
        position: absolute;
        display: block;
        left: 0;
        bottom: 0;
        width: 100%;
        height: 100%;
        background-image: linear-gradient(to top, #134921 25%, rgba(137, 164, 144, 0.72) 60%, rgba(255, 255, 255, 0) 100%);
        transform: translate(0, 20%);
        transition: all 750ms cubic-bezier(0.19, 1, 0.22, 1);
        mix-blend-mode: multiply
    }

    .card-overlay:hover::after,
    .card-overlay:focus::after {
        background-image: linear-gradient(to top, #134921 25%, rgba(137, 164, 144, 0.72) 80%, rgba(255, 255, 255, 0) 100%);
        transform: translate(0, 0)
    }

    .high-contrast .card-overlay::after {
        background-image: linear-gradient(to top, #134921 40%, rgba(137, 164, 144, 0.72) 90%, rgba(255, 255, 255, 0) 100%);
        transform: none
    }

    .sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        border: 0;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 1px, 1px, 0)
    }

    .social-col .social-networks,
    .content-social-column .social-networks {
        display: flex;
        flex-wrap: wrap;
        margin: 0;
        padding: 0;
        justify-content: center;
        list-style: none
    }

    .social-col .social-link,
    .content-social-column .social-link {
        position: relative;
        width: 2.5em;
        height: 2.5em;
        display: inline-block;
        text-indent: -9999px;
        text-decoration: none
    }

    .social-col .social-link::before,
    .content-social-column .social-link::before {
        content: "";
        position: absolute;
        display: block;
        mask-position: center;
        mask-size: contain;
        mask-repeat: no-repeat;
        -webkit-mask-position: center;
        -webkit-mask-size: contain;
        -webkit-mask-repeat: no-repeat;
        left: 50%;
        top: 50%;
        width: 1.125em;
        height: 1.125em;
        text-indent: 0;
        transform: translate(-50%, -50%);
        transition: all 300ms;
        background-color: currentColor
    }

    .social-col .social-link::after,
    .content-social-column .social-link::after {
        content: "";
        position: absolute;
        display: block;
        left: 50%;
        top: 50%;
        border-radius: 50%;
        border: 1px solid transparent;
        width: 90%;
        height: 90%;
        transform: translate(-50%, -50%);
        transition: border-color 250ms ease
    }

    .social-col .social-link:hover::after,
    .social-col .social-link:focus::after,
    .content-social-column .social-link:hover::after,
    .content-social-column .social-link:focus::after {
        border-color: currentColor
    }

    .social-col .facebook::before,
    .content-social-column .facebook::before {
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/facebook-f.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/facebook-f.svg")
    }

    .social-col .twitter::before,
    .content-social-column .twitter::before {
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/twitter.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/twitter.svg")
    }

    .social-col .google-plus::before,
    .content-social-column .google-plus::before {
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/google.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/google.svg")
    }

    .social-col .youtube::before,
    .content-social-column .youtube::before {
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/youtube.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/youtube.svg")
    }

    .social-col .linkedin::before,
    .content-social-column .linkedin::before {
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/linkedin-in.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/linkedin-in.svg")
    }

    .social-col .pinterest::before,
    .content-social-column .pinterest::before {
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/pinterest.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/pinterest.svg")
    }

    .social-col .instagram::before,
    .content-social-column .instagram::before {
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/instagram.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/instagram.svg")
    }

    .social-col .houzz::before,
    .content-social-column .houzz::before {
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/houzz.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/houzz.svg")
    }

    .social-col .yelp::before,
    .content-social-column .yelp::before {
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/yelp.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/yelp.svg")
    }

    .social-col .angieslist::before,
    .content-social-column .angieslist::before {
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/logo-angieslist.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/logo-angieslist.svg")
    }

    .social-col .homeadvisor::before,
    .content-social-column .homeadvisor::before {
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/logo-home-advisor.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/logo-home-advisor.svg")
    }

    .social-col .nextdoor::before,
    .content-social-column .nextdoor::before {
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/logo-nextdoor.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/logo-nextdoor.svg")
    }

    .social-col .snapchat::before,
    .content-social-column .snapchat::before {
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/snapchat-ghost.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/snapchat-ghost.svg")
    }

    .search-form {
        position: relative;
        width: 250px
    }

    .search-input {
        border-style: solid;
        border-width: 0 0 1px 0;
        border-radius: 0;
        border-color: #0095a3;
        padding: .25em 2em .25em .5em;
        width: 100%;
        background-color: #fff;
        color: #0095a3;
        font-size: 1em;
        font-family: var(--content-font)
    }

    .search-btn {
        position: absolute;
        top: 50%;
        right: 0;
        width: 2em;
        height: 1.75em;
        color: #0095a3;
        transform: translate(0, -50%);
        transition: all 300ms ease
    }

    .search-btn::before {
        content: "";
        position: absolute;
        display: block;
        top: calc(50% - 1px);
        left: 8px;
        width: 10px;
        height: 10px;
        margin-top: 0;
        border: 2px solid currentColor;
        background-color: transparent;
        border-radius: 50%;
        transform: translate(0, -50%)
    }

    .search-btn::after {
        content: "";
        position: absolute;
        display: block;
        bottom: 7px;
        right: 7px;
        width: 6px;
        height: 2px;
        background-color: currentColor;
        transform: rotateZ(44deg)
    }

    .search-btn:hover,
    .search-btn:focus {
        background-color: #0095a3;
        color: #fff
    }

    .bouncing-loader {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        display: none;
        align-items: center;
        justify-content: center;
        background-color: rgba(255, 255, 255, 0.5)
    }

    @media screen and (max-width:450px) {
        .bouncing-loader {
            font-size: .875em
        }
    }

    .bouncing-loader>div {
        margin: 3em .2em;
        border-radius: 50%;
        width: 1em;
        height: 1em;
        background: var(--primary-light-hex);
        animation: bouncing-loader .6s infinite alternate
    }

    .bouncing-loader>div:nth-child(2) {
        animation-delay: .2s
    }

    .bouncing-loader>div:nth-child(3) {
        animation-delay: .4s
    }

    .bouncing-loader.active {
        display: flex;
        opacity: 1;
        animation: fadeIn 850ms ease
    }

    @keyframes bouncing-loader {
        to {
            opacity: .1;
            transform: translate3d(0, -1rem, 0)
        }
    }

    .scrollbar::-webkit-scrollbar {
        width: 1em;
        padding: 0 .15em
    }

    .scrollbar::-webkit-scrollbar-track {
        background-color: transparent;
        -webkit-box-shadow: none
    }

    .scrollbar::-webkit-scrollbar-thumb {
        border-radius: 100px;
        box-shadow: inset 0 0 5px 5px rgba(var(--accent1-light), 0.5);
        border: 5px solid transparent;
        outline: 0
    }

    .scrollbar::-webkit-scrollbar-button {
        display: none
    }

    .dynamix-form input[type="text"],
    .dynamix-form input[type="tel"],
    .dynamix-form input[type="tel"]:invalid,
    .dynamix-form input[type="email"],
    .dynamix-form input[type="email"]:invalid {
        box-shadow: none;
        background-color: transparent;
        border: 0;
        font-family: var(--content-font)
    }

    .dynamix-form input[type="text"]::-ms-clear,
    .dynamix-form input[type="tel"]::-ms-clear,
    .dynamix-form input[type="tel"]:invalid::-ms-clear,
    .dynamix-form input[type="email"]::-ms-clear,
    .dynamix-form input[type="email"]:invalid::-ms-clear {
        width: 0;
        height: 0
    }

    .dynamix-form input[type="text"]::-webkit-contacts-auto-fill-button,
    .dynamix-form input[type="tel"]::-webkit-contacts-auto-fill-button,
    .dynamix-form input[type="tel"]:invalid::-webkit-contacts-auto-fill-button,
    .dynamix-form input[type="email"]::-webkit-contacts-auto-fill-button,
    .dynamix-form input[type="email"]:invalid::-webkit-contacts-auto-fill-button {
        visibility: hidden;
        display: none !important;
        pointer-events: none;
        position: absolute;
        right: 0
    }

    .dynamix-form .form-title {
        display: none
    }

    .dynamix-form input[type="radio"],
    .dynamix-form input[type="checkbox"] {
        opacity: 0
    }

    .dynamix-form select {
        border: 0;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-color: transparent;
        font-family: var(--content-font)
    }

    .dynamix-form select::-ms-expand {
        display: none
    }

    .dynamix-form textarea {
        overflow: auto;
        resize: none;
        border: 0;
        font-family: var(--content-font)
    }

    .dynamix-form input[type="submit"],
    .dynamix-form button {
        margin: 0;
        background-image: none;
        border: 0;
        cursor: pointer
    }

    .dynamix-form {
        margin-bottom: -1em
    }

    .dynamix-form .form-block {
        display: flex;
        flex-wrap: wrap;
        height: 100%;
        width: calc(100% + (1em * 2));
        margin-bottom: -1.5em;
        margin-left: -1em
    }

    .dynamix-form [class*="form-line-"] {
        position: relative;
        display: grid;
        flex: 1 0 100%;
        max-width: 100%;
        margin-bottom: 1.5em;
        padding: 0 1em
    }

    .dynamix-form [class*="form-line-"] [class*="form-line-"]:last-of-type {
        margin-bottom: 0
    }

    .dynamix-form [class*="form-line-"][class*="-fifth"] {
        flex: 1 0 18%
    }

    @media screen and (max-width:860px) {
        .dynamix-form [class*="form-line-"][class*="-fifth"] {
            flex: 1 0 100%;
            max-width: 100%
        }
    }

    .dynamix-form [class*="form-line-"][class*="-half"] {
        flex: 1 0 50%;
        max-width: 50%
    }

    @media screen and (max-width:860px) {
        .dynamix-form [class*="form-line-"][class*="-half"] {
            flex: 1 0 100%;
            max-width: 100%
        }
    }

    .dynamix-form [class*="form-line-"][class*="-third"] {
        flex: 1 0 33.333%;
        max-width: 33.333%
    }

    @media screen and (max-width:860px) {
        .dynamix-form [class*="form-line-"][class*="-third"] {
            flex: 1 0 100%;
            max-width: 100%
        }
    }

    .dynamix-form [class*="form-line-"][class*="-two-thirds"] {
        flex: 1 0 66.666%;
        max-width: 66.666%
    }

    @media screen and (max-width:860px) {
        .dynamix-form [class*="form-line-"][class*="-two-thirds"] {
            flex: 1 0 100%;
            max-width: 100%
        }
    }

    .dynamix-form [class*="form-line-"][class*="-custom"] {
        flex: 1 0 10%;
        max-width: 10%
    }

    @media screen and (max-width:860px) {
        .dynamix-form [class*="form-line-"][class*="-custom"] {
            flex: 1 0 100%;
            max-width: 100%
        }
    }

    .dynamix-form [class*="form-line-"][class*="none"] {
        margin: 0;
        display: none
    }

    .dynamix-form input[type="text"],
    .dynamix-form input[type="tel"],
    .dynamix-form input[type="tel"]:invalid,
    .dynamix-form input[type="email"],
    .dynamix-form input[type="email"]:invalid,
    .dynamix-form textarea {
        display: block;
        width: 100%;
        padding: .5em;
        font-size: 1em;
        background-color: transparent;
        border: 0;
        border-bottom: 1px solid #0095a3;
        border-radius: 0
    }

    .dynamix-form textarea {
        min-height: 6em;
        border-radius: 0;
        position: absolute;
        top: 0;
        left: 1.5em;
        height: 100%;
        width: calc(100% - 3em)
    }

    @media screen and (max-width:860px) {
        .dynamix-form textarea {
            position: static;
            width: 100%
        }
    }

    .dynamix-form label {
        color: #0095a3;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .1em
    }

    .dynamix-form .file-upload {
        position: relative;
        display: flex;
        flex-wrap: wrap;
        border: 1px dashed #f1f1f1
    }

    .dynamix-form .file-upload:focus-within {
        border: 1px solid #000
    }

    .dynamix-form .file-upload input[type='file'] {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        opacity: .01;
        cursor: pointer
    }

    .dynamix-form .file-upload input[type='file']+label {
        position: relative;
        display: block;
        padding: 1em;
        width: 100%;
        line-height: 1.5;
        text-overflow: ellipsis;
        text-align: left;
        white-space: nowrap;
        overflow: hidden;
        cursor: pointer;
        transition: background-color 300ms ease
    }

    .dynamix-form .file-upload input[type='file']+label:hover,
    .dynamix-form .file-upload input[type='file']+label:focus {
        background-color: #f1f1f1
    }

    .dynamix-form .file-upload input[type='file']+label.uploaded {
        color: #999
    }

    .dynamix-form .file-upload label {
        left: 0
    }

    .dynamix-form .select-label {
        position: relative
    }

    .dynamix-form .select-label::before {
        content: "";
        position: absolute;
        display: block;
        mask-position: center;
        mask-size: contain;
        mask-repeat: no-repeat;
        -webkit-mask-position: center;
        -webkit-mask-size: contain;
        -webkit-mask-repeat: no-repeat;
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/sort.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/sort.svg");
        right: .5em;
        top: 50%;
        width: 1em;
        height: 1em;
        pointer-events: none;
        transform: translate(50%, -50%);
        background-color: #0095a3
    }

    .dynamix-form select {
        display: block;
        width: 100%;
        padding: .5em;
        border-bottom: 1px solid #0095a3;
        border-radius: 0;
        color: #0095a3;
        font-size: 1em;
        cursor: pointer
    }

    .high-contrast .dynamix-form select {
        color: var(--content-hex)
    }

    .dynamix-form input[type="radio"]~label,
    .dynamix-form input[type="checkbox"]~label {
        position: relative;
        padding-left: 1.25em;
        cursor: pointer
    }

    .dynamix-form input[type="radio"]~label::before,
    .dynamix-form input[type="checkbox"]~label::before {
        content: "";
        position: absolute;
        display: block;
        left: 0;
        top: 50%;
        width: .75em;
        height: .75em;
        margin-top: -0.375em;
        box-sizing: border-box;
        border: 1px solid #f1f1f1;
        box-shadow: inset 0 0 0 .15em transparent, inset 0 0 0 .375em transparent;
        transition: box-shadow 325ms ease
    }

    .dynamix-form input[type="radio"]:checked~label::before,
    .dynamix-form input[type="checkbox"]:checked~label::before {
        background-color: #000;
        box-shadow: inset 0 0 0 .15em #000, inset 0 0 0 .375em #000
    }

    .dynamix-form input[type="radio"]:hover~label::before,
    .dynamix-form input[type="radio"]:focus~label::before,
    .dynamix-form input[type="checkbox"]:hover~label::before,
    .dynamix-form input[type="checkbox"]:focus~label::before {
        background-color: rgba(0, 0, 0, 0.25);
        box-shadow: inset 0 0 0 .15em rgba(0, 0, 0, 0.25), inset 0 0 0 .375em rgba(0, 0, 0, 0.25)
    }

    .dynamix-form input[type="radio"]~label::before {
        border-radius: 50%
    }

    .dynamix-form ::-moz-placeholder {
        color: #0095a3
    }

    .dynamix-form ::placeholder {
        color: #0095a3
    }

    .high-contrast .dynamix-form ::-moz-placeholder {
        color: var(--content-hex)
    }

    .high-contrast .dynamix-form ::placeholder {
        color: var(--content-hex)
    }

    .dynamix-form.compact-form .embellished-input::before {
        right: 1em
    }

    .dynamix-form .listbox {
        position: absolute;
        left: 1em;
        top: 100%;
        z-index: 1;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.25);
        border-radius: 5px;
        width: calc(100% - 2em);
        max-height: 15em;
        background-color: #fff;
        color: #243772;
        list-style: none;
        overflow-y: auto
    }

    .dynamix-form .listbox-item {
        padding: .5em .75em;
        color: rgba(var(--primary), 0.75);
        cursor: default;
        transition: all 200ms ease
    }

    .high-contrast .dynamix-form .listbox-item {
        color: #0095a3
    }

    .dynamix-form .listbox-item:hover,
    .dynamix-form .listbox-item.focused {
        background-color: #0095a3;
        color: #fff
    }

    .form-btn-right button {
        display: block;
        margin: 0 auto;
        margin-right: 0
    }

    .textarea-rel textarea {
        position: relative;
        left: 0;
        width: 100%
    }

    .layout-smg-accordion-content .width-container {
        max-width: 1000px
    }

    .layout-smg-accordion-content .accordion-wrapper {
        display: grid;
        grid-gap: 2px;
        border-radius: 5px;
        overflow: hidden
    }

    .layout-smg-accordion-content .accordion-wrapper:not(:first-child) {
        margin-top: 2.5em
    }

    .layout-smg-accordion-content .details[open] .accordion-content {
        opacity: 1;
        transform: translate3d(0, 0, 0);
        animation: fadeUp 850ms cubic-bezier(0.19, 1, 0.22, 1)
    }

    .layout-smg-accordion-content .details[open] .toggle::before {
        opacity: 0;
        transform: translate(-50%, -50%) rotate(90deg)
    }

    .layout-smg-accordion-content .summary {
        position: relative;
        margin: 0;
        padding: 1em 1em 1em 4em;
        color: #fff;
        background-color: var(--accent1-hex);
        text-align: left;
        letter-spacing: .1em;
        list-style: none;
        cursor: pointer
    }

    @media screen and (min-width:501px) {
        .layout-smg-accordion-content .summary {
            text-transform: uppercase
        }
    }

    .layout-smg-accordion-content .summary::-webkit-details-marker {
        display: none
    }

    .layout-smg-accordion-content .summary:hover .toggle,
    .layout-smg-accordion-content .summary:focus .toggle {
        background-color: rgba(var(--accent3), 0.5)
    }

    .layout-smg-accordion-content .accordion-content {
        padding: 1.5em 1.5em 2em;
        background-color: var(--accent3-hex)
    }

    .layout-smg-accordion-content .toggle {
        position: absolute;
        top: 50%;
        left: 1em;
        width: 2em;
        height: 2em;
        transform: translate(0, -50%);
        transition: all 300ms ease
    }

    .layout-smg-accordion-content .toggle::before,
    .layout-smg-accordion-content .toggle::after {
        content: "";
        position: absolute;
        display: block;
        top: 50%;
        left: 50%;
        height: 2px;
        width: 50%;
        background: currentColor;
        transition: all 300ms ease;
        transform: translate(-50%, -50%)
    }

    .layout-smg-accordion-content .toggle::before {
        height: 50%;
        width: 2px;
        transform: translate(-50%, -50%) rotate(0deg)
    }

    .layout-smg-full-width-video {
        position: relative;
        margin: 4em 0;
        padding: 4em 0
    }

    .layout-smg-full-width-video::before {
        content: "";
        position: absolute;
        display: block;
        left: 0;
        top: 0;
        z-index: 1;
        width: 100%;
        height: 100%;
        background-image: linear-gradient(to left, rgba(var(--accent1), 1) 0, rgba(255, 255, 255, 0) 50%)
    }

    .layout-smg-full-width-video.overlay-green::before {
        background-image: linear-gradient(to left, rgba(var(--primary), 1) 0, rgba(255, 255, 255, 0) 50%)
    }

    .layout-smg-full-width-video.overlay-green .content-wrapper {
        border-color: #0095a3
    }

    .layout-smg-full-width-video.overlay-none::before {
        display: none
    }

    .layout-smg-full-width-video .width-container {
        position: relative;
        align-items: flex-end;
        justify-content: flex-end;
        min-height: 30em
    }

    @media screen and (max-width:1200px) {
        .layout-smg-full-width-video .width-container {
            min-height: 20em
        }
    }

    .layout-smg-full-width-video .play-btn {
        position: absolute;
        top: 50%;
        right: 10%;
        z-index: 1;
        transform: translate(0, -50%)
    }

    .layout-smg-full-width-video .content-wrapper {
        position: relative;
        z-index: 1;
        margin-bottom: -8em;
        box-shadow: 0 20px 20px 0 rgba(var(--accent1), 0.1);
        border-left: 7px solid var(--accent1-hex);
        border-radius: 5px 0 0 5px;
        padding: 2.75em 2em 2em;
        background-color: #fff;
        max-inline-size: 60ch
    }

    .layout-smg-full-width-video .content-wrapper .play-btn {
        top: 0;
        right: 3em
    }

    .layout-smg-2-column-content-links {
        position: relative;
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover
    }

    @media screen and (min-width:1201px) {
        .layout-smg-2-column-content-links.right-aligned .width-container {
            grid-template-columns: 1fr 1.5fr
        }
    }

    .layout-smg-2-column-content-links .width-container {
        grid-gap: 3em
    }

    .layout-smg-2-column-content-links .column-container {
        grid-gap: 3em
    }

    @media screen and (min-width:601px) {
        .layout-smg-2-column-content-links .column-container {
            grid-template-columns: 1fr 1fr;
            grid-gap: 4em
        }
    }

    .layout-smg-2-column-content-links .list-wrapper {
        display: grid;
        grid-gap: .5em;
        list-style: none
    }

    .layout-smg-2-column-content-links .list-wrapper:not(:first-child) {
        margin-top: 1em
    }

    .layout-smg-2-column-content-links .link-item {
        position: relative;
        font-weight: 500;
        color: #0095a3;
        text-decoration: none
    }

    .layout-smg-2-column-content-links .link-item::after {
        content: '';
        display: inline-block;
        margin-left: .5em;
        mask-position: center;
        mask-size: contain;
        mask-repeat: no-repeat;
        -webkit-mask-position: center;
        -webkit-mask-size: contain;
        -webkit-mask-repeat: no-repeat;
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-arrow-right.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-arrow-right.svg");
        width: .75em;
        height: .75em;
        background-color: currentColor;
        opacity: 0;
        transition: opacity 300ms ease
    }

    .layout-smg-2-column-content-links .link-item:hover::after,
    .layout-smg-2-column-content-links .link-item:focus::after {
        opacity: 1
    }

    .layout-smg-2-column-content-links .icon-file {
        padding-left: 2em
    }

    .layout-smg-2-column-content-links .icon-file::before {
        content: "";
        position: absolute;
        display: block;
        mask-position: center;
        mask-size: contain;
        mask-repeat: no-repeat;
        -webkit-mask-position: center;
        -webkit-mask-size: contain;
        -webkit-mask-repeat: no-repeat;
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-file.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-file.svg");
        left: 0;
        top: 4px;
        width: 1em;
        height: 1em;
        background-color: currentColor;
        transition: opacity 300ms ease
    }

    .layout-smg-2-column-content-links .btn-wrapper:not(:first-child) {
        margin-top: 1.5em
    }

    .layout-smg-2-column-content-links.column-overlay .column-container {
        grid-gap: 2em
    }

    @media screen and (max-width:1000px) {
        .layout-smg-2-column-content-links.column-overlay .column-container {
            grid-gap: unset
        }
    }

    @media screen and (max-width:800px) {
        .layout-smg-2-column-content-links.column-overlay .column-container {
            grid-template-columns: 1fr
        }
    }

    .layout-smg-2-column-content-links.column-overlay .column-container:not(:first-child) {
        margin-top: 3em
    }

    .layout-smg-2-column-content-links .column-1 {
        position: relative;
        background-color: #0095a3;
        color: #fff
    }

    @media screen and (min-width:801px) {
        .layout-smg-2-column-content-links .column-1 {
            border-radius: 0 500px 500px 0;
            overflow: hidden
        }
    }

    .layout-smg-2-column-content-links .column-1 .bg-image {
        opacity: .2
    }

    @media screen and (min-width:801px) {
        .layout-smg-2-column-content-links .column-1 .column-inner {
            margin-left: auto;
            padding-right: 6em
        }
    }

    .layout-smg-2-column-content-links .column-1 .section-title,
    .layout-smg-2-column-content-links .column-1 .link-item {
        color: #fff
    }

    .layout-smg-2-column-content-links .column-1 .btn {
        border-color: #fff;
        background-color: #fff;
        color: #0095a3
    }

    .layout-smg-2-column-content-links .column-1 .content-container a:not(.btn) {
        color: #fff
    }

    @media screen and (max-width:800px) {
        .layout-smg-2-column-content-links .column-2 .column-inner {
            padding-bottom: 0
        }
    }

    .layout-smg-2-column-content-links .column-inner {
        padding: 3em;
        max-width: 670px
    }

    @media screen and (max-width:700px) {
        .layout-smg-2-column-content-links .column-inner {
            padding: 3em 1em
        }
    }

    .layout-smg-table .width-container {
        max-width: 1200px
    }

    .layout-smg-table .content-container {
        margin-right: auto;
        margin-left: auto;
        max-width: 1000px
    }

    .layout-smg-table .table-wrapper {
        display: grid;
        border-radius: 5px;
        background-color: var(--accent3-hex);
        overflow: auto
    }

    .layout-smg-table .table-wrapper:not(:first-child) {
        margin-top: 3em
    }

    .layout-smg-table .columns-2 {
        grid-template-columns: repeat(2, auto)
    }

    .layout-smg-table .columns-3 {
        grid-template-columns: repeat(3, auto)
    }

    @media screen and (max-width:950px) {
        .layout-smg-table .columns-3 {
            grid-template-columns: repeat(2, auto)
        }
    }

    @media screen and (max-width:950px) {
        .layout-smg-table .columns-3 .item-0 {
            grid-column: span 2
        }
    }

    .layout-smg-table .columns-4 {
        grid-template-columns: repeat(4, auto)
    }

    @media screen and (max-width:950px) {
        .layout-smg-table .columns-4 {
            grid-template-columns: repeat(3, auto)
        }
    }

    @media screen and (max-width:950px) {
        .layout-smg-table .columns-4 .item-0 {
            grid-column: span 3
        }
    }

    .layout-smg-table .columns-5 {
        grid-template-columns: repeat(5, auto)
    }

    @media screen and (max-width:950px) {
        .layout-smg-table .columns-5 {
            grid-template-columns: repeat(4, auto)
        }
    }

    @media screen and (max-width:950px) {
        .layout-smg-table .columns-5 .item-0 {
            grid-column: span 4
        }
    }

    @media screen and (max-width:950px) {

        .layout-smg-table .columns-3 .item-0,
        .layout-smg-table .columns-4 .item-0,
        .layout-smg-table .columns-5 .item-0 {
            background-color: var(--accent1-hex);
            color: #fff;
            text-align: center
        }
    }

    @media screen and (max-width:950px) {

        .layout-smg-table .columns-3 .column-title,
        .layout-smg-table .columns-4 .column-title,
        .layout-smg-table .columns-5 .column-title {
            display: none
        }
    }

    @media screen and (max-width:950px) {

        .layout-smg-table .columns-3 .row-title,
        .layout-smg-table .columns-4 .row-title,
        .layout-smg-table .columns-5 .row-title {
            display: block
        }
    }

    .layout-smg-table .item {
        padding: .75em;
        border-bottom: 4px solid #fff
    }

    .layout-smg-table .column-title {
        background-color: var(--accent1-hex);
        color: #fff;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .1em
    }

    .layout-smg-table .row-title {
        display: none;
        font-weight: 600;
        text-transform: uppercase
    }

    .layout-smg-faq .faq-container {
        position: relative;
        display: grid;
        grid-template-columns: 1fr 1fr;
        grid-gap: 2rem
    }

    @media screen and (max-width:900px) {
        .layout-smg-faq .faq-container {
            grid-template-columns: 1fr
        }
    }

    .layout-smg-faq .faq-container:not(:first-child) {
        margin-top: 3em
    }

    .layout-smg-faq .question {
        position: relative;
        display: grid;
        align-items: center;
        margin: 0 0 1rem 0;
        border: 0;
        padding: 0 0 0 5rem;
        min-height: 3.5rem;
        color: var(--accent1-hex);
        font-size: 1.25em;
        font-weight: 600;
        line-height: 1.25
    }

    .layout-smg-faq .answer {
        position: relative;
        padding-left: 5em
    }

    .layout-smg-faq .active .excerpt-wrapper {
        display: none
    }

    .layout-smg-faq .active .full-content {
        display: block
    }

    .layout-smg-faq .active .toggle-btn::before {
        opacity: 0;
        transform: translate(-50%, -50%) rotate(90deg)
    }

    .layout-smg-faq .marker {
        position: absolute;
        left: 0;
        top: 0;
        border-radius: 50%;
        width: 3.5rem;
        height: 3.5rem;
        font-weight: 600;
        text-align: center;
        line-height: 3.5rem
    }

    .layout-smg-faq .question-marker {
        background-color: var(--accent1-hex);
        color: #fff
    }

    .layout-smg-faq .answer-marker {
        background-color: var(--accent3-hex);
        color: var(--accent1-hex)
    }

    .layout-smg-faq .full-content {
        display: none
    }

    .layout-smg-faq .toggle-btn {
        position: relative;
        margin-top: .5em;
        padding: 0 .5em 0 1.5em;
        color: var(--accent1-light-hex);
        font-weight: 600;
        letter-spacing: .1em;
        transition: color 300ms ease
    }

    .layout-smg-faq .toggle-btn::before {
        content: "";
        position: absolute;
        display: block;
        top: 50%;
        left: .5em;
        height: 12px;
        width: 2px;
        background-color: currentColor;
        transform: translate(-50%, -50%);
        transition: transform 300ms ease, opacity 300ms ease
    }

    .layout-smg-faq .toggle-btn::after {
        content: "";
        position: absolute;
        display: block;
        top: 50%;
        left: .5em;
        height: 2px;
        width: 12px;
        background-color: currentColor;
        transform: translate(-50%, -50%)
    }

    .layout-smg-faq .toggle-btn:hover,
    .layout-smg-faq .toggle-btn:focus {
        color: var(--primary-dark-hex)
    }

    .high-contrast .layout-smg-faq .toggle-btn {
        color: var(--accent1-hex)
    }

    .layout-smg-content-image-links .content-container {
        margin-right: auto;
        margin-left: auto;
        max-width: 1000px
    }

    .layout-smg-content-image-links .column-grid {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        margin: 0 -4em -3em 0;
        list-style: none
    }

    @media screen and (max-width:1200px) {
        .layout-smg-content-image-links .column-grid {
            margin: 0 -3em -3em 0
        }
    }

    .layout-smg-content-image-links .column-grid:not(:first-child) {
        margin-top: 3em
    }

    .layout-smg-content-image-links .column-item {
        max-width: 22em;
        flex: 0 0 100%
    }

    @media screen and (min-width:501px) {
        .layout-smg-content-image-links .column-item {
            flex: 0 0 50%
        }
    }

    @media screen and (min-width:851px) {
        .layout-smg-content-image-links .column-3 {
            flex: 0 0 33.333%
        }
    }

    @media screen and (min-width:1001px) {
        .layout-smg-content-image-links .column-4 {
            flex: 0 0 25%
        }
    }

    .layout-smg-content-image-links .column-link {
        display: block;
        margin: 0 4em 3em 0;
        clip-path: inset(0 0 0 0 round 5px);
        padding-top: 110%;
        color: #fff;
        text-decoration: none;
        overflow: hidden
    }

    @media screen and (max-width:1200px) {
        .layout-smg-content-image-links .column-link {
            margin: 0 3em 3em 0
        }
    }

    .layout-smg-content-image-links .column-link:hover .column-link-inner,
    .layout-smg-content-image-links .column-link:focus .column-link-inner {
        transform: translate3d(0, 0, 0)
    }

    .layout-smg-content-image-links .column-link:hover .column-link-inner::after,
    .layout-smg-content-image-links .column-link:focus .column-link-inner::after {
        transform: scale3d(1, 1, 1)
    }

    .layout-smg-content-image-links .column-link:hover .column-text,
    .layout-smg-content-image-links .column-link:focus .column-text {
        display: block
    }

    .layout-smg-content-image-links .column-link-inner {
        position: absolute;
        left: 0;
        bottom: 0;
        z-index: 1;
        display: grid;
        padding: .5em 1.5em 1.5em;
        width: 100%;
        transform: translate3d(0, 2em, 0);
        transition: all 650ms cubic-bezier(0.19, 1, 0.22, 1)
    }

    @media screen and (max-width:1200px) {
        .layout-smg-content-image-links .column-link-inner {
            padding: .5em 1em 1.5em
        }
    }

    .layout-smg-content-image-links .column-link-inner::after {
        content: "";
        display: block;
        mask-position: center;
        mask-size: contain;
        mask-repeat: no-repeat;
        -webkit-mask-position: center;
        -webkit-mask-size: contain;
        -webkit-mask-repeat: no-repeat;
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-arrow-right.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-arrow-right.svg");
        margin-top: 1em;
        width: .875em;
        height: .875em;
        background-color: currentColor;
        transform: scale3d(1, 0, 1);
        transform-origin: 100% 100%;
        transition: transform 350ms ease
    }

    .layout-smg-content-image-links .column-title {
        font-size: 1.25em;
        font-weight: 600;
        line-height: 1.25
    }

    .layout-smg-content-image-links .column-text {
        display: none;
        margin-top: 1em;
        letter-spacing: .1em
    }

    .layout-smg-disclaimer {
        padding: 1em 0
    }

    .layout-smg-disclaimer .content-container {
        max-width: 1000px;
        color: var(--content-hex);
        opacity: .5
    }

    .high-contrast .layout-smg-disclaimer .content-container {
        opacity: 1
    }

    .layout-smg-disclaimer .content-container p {
        line-height: 1.25
    }

    .layout-smg-disclaimer .content-container p+*,
    .layout-smg-disclaimer .content-container ul+*,
    .layout-smg-disclaimer .content-container ol+* {
        margin-top: .25em
    }

    .layout-smg-leadership-team-grid .column-grid {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        margin: 0 -4em -3em 0;
        list-style: none
    }

    @media screen and (max-width:1200px) {
        .layout-smg-leadership-team-grid .column-grid {
            margin: 0 -3em -3em 0
        }
    }

    .layout-smg-leadership-team-grid .column-grid:not(:first-child) {
        margin-top: 3em
    }

    .layout-smg-leadership-team-grid .column-wrapper {
        max-width: 22em;
        flex: 0 0 100%
    }

    @media screen and (min-width:501px) {
        .layout-smg-leadership-team-grid .column-wrapper {
            flex: 0 0 50%
        }
    }

    @media screen and (min-width:851px) {
        .layout-smg-leadership-team-grid .column-3 {
            flex: 0 0 33.333%
        }
    }

    @media screen and (min-width:1001px) {
        .layout-smg-leadership-team-grid .column-4 {
            flex: 0 0 25%
        }
    }

    .layout-smg-leadership-team-grid .column-item {
        position: relative;
        margin: 0 4em 3em 0;
        padding-top: 110%;
        height: 0;
        border-radius: 5px;
        color: #fff;
        overflow: hidden
    }

    @media screen and (max-width:1200px) {
        .layout-smg-leadership-team-grid .column-item {
            margin: 0 3em 3em 0
        }
    }

    .layout-smg-leadership-team-grid .modal-btn {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        text-align: left;
        cursor: pointer
    }

    .layout-smg-leadership-team-grid .modal-btn:hover .column-item-inner,
    .layout-smg-leadership-team-grid .modal-btn:focus .column-item-inner {
        transform: translate3d(0, 0, 0)
    }

    .layout-smg-leadership-team-grid .modal-btn:hover .column-item-inner::after,
    .layout-smg-leadership-team-grid .modal-btn:focus .column-item-inner::after {
        transform: scale3d(1, 1, 1)
    }

    .layout-smg-leadership-team-grid .static-overlay::after {
        content: "";
        position: absolute;
        display: block;
        left: 0;
        bottom: 0;
        width: 100%;
        height: 100%;
        background-image: linear-gradient(to top, #134921 25%, rgba(137, 164, 144, 0.72) 60%, rgba(255, 255, 255, 0) 100%);
        transform: translate(0, 20%);
        transition: all 750ms cubic-bezier(0.19, 1, 0.22, 1);
        mix-blend-mode: multiply
    }

    .high-contrast .layout-smg-leadership-team-grid .static-overlay::after {
        background-image: linear-gradient(to top, #134921 40%, rgba(137, 164, 144, 0.72) 90%, rgba(255, 255, 255, 0) 100%);
        transform: none
    }

    .layout-smg-leadership-team-grid .column-item-inner {
        position: absolute;
        left: 0;
        bottom: 0;
        z-index: 1;
        display: grid;
        padding: .5em 1.5em 1.5em;
        width: 100%;
        transform: translate3d(0, 2em, 0);
        transition: all 450ms cubic-bezier(0.19, 1, 0.22, 1)
    }

    @media screen and (max-width:1200px) {
        .layout-smg-leadership-team-grid .column-item-inner {
            padding: .5em 1em 1.5em
        }
    }

    .layout-smg-leadership-team-grid .column-item-inner::after {
        content: "";
        display: block;
        mask-position: center;
        mask-size: contain;
        mask-repeat: no-repeat;
        -webkit-mask-position: center;
        -webkit-mask-size: contain;
        -webkit-mask-repeat: no-repeat;
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-arrow-right.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-arrow-right.svg");
        margin-top: 1em;
        width: .875em;
        height: .875em;
        background-color: currentColor;
        transform: scale3d(1, 0, 1);
        transform-origin: 100% 100%;
        transition: transform 350ms ease
    }

    .layout-smg-leadership-team-grid .column-title {
        display: block;
        margin-top: .5em;
        font-size: 1.25em;
        font-weight: 600;
        line-height: 1.25
    }

    .layout-smg-leadership-team-grid .column-text {
        display: block;
        letter-spacing: .1em
    }

    .layout-smg-available-positions .positions-grid:not(:first-child) {
        margin-top: 3em
    }

    .layout-smg-available-positions .grid-row {
        grid-gap: .25em 1em;
        align-items: center;
        justify-content: flex-start;
        padding: 1em 1.5em;
        background-color: var(--accent3-hex)
    }

    @media screen and (min-width:851px) {
        .layout-smg-available-positions .grid-row {
            grid-template-columns: 1fr 15% 15%;
            grid-gap: 1em
        }
    }

    .layout-smg-available-positions .heading-row {
        border-radius: 5px 5px 0 0;
        border-bottom: 4px solid #fff;
        background-color: var(--accent1-hex);
        color: #fff
    }

    @media screen and (max-width:850px) {
        .layout-smg-available-positions .heading-row {
            display: none
        }
    }

    .layout-smg-available-positions .heading-row-title {
        text-transform: uppercase;
        letter-spacing: .1em
    }

    .layout-smg-available-positions .row-title {
        font-weight: 600
    }

    @media screen and (max-width:850px) {
        .layout-smg-available-positions .row-title {
            opacity: .5
        }

        .high-contrast .layout-smg-available-positions .row-title {
            opacity: 1
        }

        .layout-smg-available-positions .row-title:first-child {
            grid-column: span 2;
            color: var(--accent1-hex);
            font-size: 1.2em;
            opacity: 1
        }
    }

    .layout-smg-available-positions .data-details-row {
        border-bottom: 4px solid #fff;
        padding: 0 1em 1em 2.5em
    }

    @media screen and (max-width:850px) {
        .layout-smg-available-positions .data-details-row {
            padding: 0 1.5em 1em;
            grid-gap: 1em
        }
    }

    @media screen and (min-width:851px) {
        .layout-smg-available-positions .row-link {
            grid-column: span 2;
            justify-self: center
        }
    }

    .layout-smg-available-positions .btn {
        padding-top: .5em;
        padding-bottom: .5em
    }

    .layout-smg-physician-bio:first-child {
        padding-top: 0
    }

    .layout-smg-physician-bio .width-container {
        grid-gap: 2em
    }

    @media screen and (min-width:801px) {
        .layout-smg-physician-bio .width-container {
            grid-template-columns: 20em auto;
            grid-template-rows: auto 1fr;
            grid-gap: 0 4em
        }
    }

    .layout-smg-physician-bio .main-title {
        position: relative;
        z-index: 1;
        border-bottom: 1px solid rgba(var(--content), 0.25);
        padding-bottom: 1.5rem;
        text-shadow: none;
        font-family: var(--typekit-font)
    }

    @media screen and (min-width:801px) {
        .layout-smg-physician-bio .main-title {
            margin: 2rem 0;
            max-inline-size: 12ch
        }
    }

    .layout-smg-physician-bio .image-container {
        max-width: 20em
    }

    @media screen and (min-width:801px) {
        .layout-smg-physician-bio .image-container {
            position: relative;
            grid-column: 1;
            grid-row: 1 / span 2
        }

        .layout-smg-physician-bio .image-container::before {
            content: "";
            position: absolute;
            display: block;
            left: 100%;
            top: 0;
            width: 100vw;
            height: 100%;
            background-image: linear-gradient(to right, rgba(var(--primary-medium), 0.05) 0, rgba(255, 255, 255, 0) 50%)
        }
    }

    .layout-smg-physician-bio .image-wrapper {
        position: relative;
        padding-top: 120%;
        height: 0
    }

    .layout-smg-physician-bio .rating-wrapper {
        background-color: #0095a3;
        color: #fff;
        padding: .5em 1em
    }

    .layout-smg-physician-bio .rating-title {
        text-transform: uppercase;
        letter-spacing: .1em
    }

    .layout-smg-physician-bio .content-wrapper {
        position: relative
    }

    @media screen and (min-width:951px) {
        .layout-smg-physician-bio .content-wrapper {
            -moz-column-count: 2;
            column-count: 2;
            -moz-column-gap: 2em;
            column-gap: 2em
        }
    }

    .layout-smg-physician-bio .content-row {
        page-break-inside: avoid;
        -moz-column-break-inside: avoid;
        break-inside: avoid;
        padding-bottom: 1.25em
    }

    .layout-smg-physician-bio .item-list {
        grid-gap: .25em;
        list-style: none
    }

    .layout-smg-physician-bio .office-item-list {
        grid-gap: .5em
    }

    .layout-smg-physician-bio .office-link-wrapper {
        position: relative;
        margin-left: 1em
    }

    .layout-smg-physician-bio .office-link-wrapper::before {
        content: "";
        position: absolute;
        display: block;
        top: .4em;
        left: -1em;
        border-top: 5px solid transparent;
        border-left: 7px solid #0095a3;
        border-bottom: 5px solid transparent;
        border-radius: 2px;
        width: 0;
        height: 0
    }

    .layout-smg-physician-bio .office-link {
        border-bottom: 1px solid transparent;
        color: #0095a3;
        font-weight: 600;
        text-decoration: none;
        transition: all 300ms ease
    }

    .layout-smg-physician-bio .office-link:hover,
    .layout-smg-physician-bio .office-link:focus {
        border-color: currentColor
    }

    .layout-smg-physician-bio .content-title {
        font-size: 1em;
        text-transform: uppercase;
        letter-spacing: .1em
    }

    .layout-smg-physician-bio .content-title+* {
        margin-top: .5em
    }

    .layout-smg-physician-bio .providerStarWidget {
        font-family: var(--content-font)
    }

    .layout-smg-physician-bio .providerStarWidget #providerRating {
        color: #fff
    }

    .layout-smg-physician-bio .btn-wrapper {
        padding: 1em 0;
        text-align: center
    }

    .layout-smg-location-details {
        padding: 0
    }

    .layout-smg-location-details .width-container {
        grid-template-columns: 2fr 3fr
    }

    @media screen and (max-width:850px) {
        .layout-smg-location-details .width-container {
            grid-template-columns: 1fr;
            padding: 0
        }
    }

    .layout-smg-location-details .column-1 {
        display: grid;
        grid-auto-flow: column;
        grid-gap: 2em;
        justify-content: flex-start;
        padding: 4em 0 4em 4em
    }

    @media screen and (max-width:950px) {
        .layout-smg-location-details .column-1 {
            padding: 3em 0 3em 2em
        }
    }

    @media screen and (max-width:550px) {
        .layout-smg-location-details .column-1 {
            grid-auto-flow: unset;
            padding: 2em 0 2em 1em
        }
    }

    .layout-smg-location-details .column-1::after {
        content: "";
        position: absolute;
        display: block;
        mask-position: center;
        mask-size: contain;
        mask-repeat: no-repeat;
        -webkit-mask-position: center;
        -webkit-mask-size: contain;
        -webkit-mask-repeat: no-repeat;
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-direction.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-direction.svg");
        right: 0;
        bottom: 0;
        width: 10em;
        height: 10em;
        background-color: var(--primary-medium-hex);
        opacity: .1
    }

    .layout-smg-location-details .content-column {
        display: grid;
        grid-gap: .75em;
        align-content: flex-start
    }

    .layout-smg-location-details .column-title {
        margin-bottom: .5em
    }

    .layout-smg-location-details .content-row {
        position: relative;
        padding-left: 1.75em;
        text-decoration: none;
        word-break: break-all
    }

    .layout-smg-location-details .content-row::before {
        content: "";
        position: absolute;
        display: block;
        mask-position: center;
        mask-size: contain;
        mask-repeat: no-repeat;
        -webkit-mask-position: center;
        -webkit-mask-size: contain;
        -webkit-mask-repeat: no-repeat;
        top: .25em;
        left: 0;
        width: 1em;
        height: 1em;
        background-color: #0095a3;
        transform: rotateY(0deg)
    }

    .layout-smg-location-details .link-item:hover::before,
    .layout-smg-location-details .link-item:focus::before {
        transform: rotateY(360deg);
        transition: transform 500ms
    }

    .layout-smg-location-details .icon-map-marker::before {
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-map-marker.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-map-marker.svg")
    }

    .layout-smg-location-details .icon-phone::before {
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-phone-rotary.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-phone-rotary.svg")
    }

    .layout-smg-location-details .icon-fax::before {
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-fax.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-fax.svg")
    }

    .layout-smg-location-details .icon-monitor::before {
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-monitor.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-monitor.svg")
    }

    .layout-smg-location-details .icon-clock::before {
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-clock.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-clock.svg")
    }

    @media screen and (min-width:851px) {
        .layout-smg-location-details .column-2 {
            grid-column: 1;
            grid-row: 1
        }
    }

    .layout-smg-location-details .map {
        position: relative;
        width: 100%;
        height: 100%;
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat
    }

    @media screen and (max-width:850px) {
        .layout-smg-location-details .map {
            padding-top: 56.25%;
            height: 0
        }
    }

    .layout-smg-location-details .map::before {
        content: "";
        position: absolute;
        display: block;
        mask-position: center;
        mask-size: contain;
        mask-repeat: no-repeat;
        -webkit-mask-position: center;
        -webkit-mask-size: contain;
        -webkit-mask-repeat: no-repeat;
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-map-marker.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-map-marker.svg");
        top: 50%;
        left: 50%;
        width: 2em;
        height: 2em;
        background-color: #0095a3;
        transform: translate(-50%, -100%)
    }

    .layout-smg-county-locations-grid {
        background-image: linear-gradient(to right, rgba(var(--primary-medium), 0.05) 0, rgba(255, 255, 255, 0) 100%)
    }

    .layout-smg-county-locations-grid .width-container {
        position: relative;
        z-index: 0
    }

    .layout-smg-county-locations-grid .width-container::before {
        content: "";
        position: absolute;
        display: block;
        mask-position: center;
        mask-size: contain;
        mask-repeat: no-repeat;
        -webkit-mask-position: center;
        -webkit-mask-size: contain;
        -webkit-mask-repeat: no-repeat;
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-direction.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-direction.svg");
        right: 0;
        bottom: 0;
        z-index: -1;
        width: 10em;
        height: 10em;
        background-color: var(--primary-medium-hex);
        opacity: .1
    }

    @media screen and (min-width:1401px) {
        .layout-smg-county-locations-grid .width-container::before {
            right: -3em
        }
    }

    .layout-smg-county-locations-grid .main-title:nth-child(3) {
        margin-top: 4rem
    }

    .layout-smg-county-locations-grid .column-grid {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        margin: 0 -4em -3em 0;
        list-style: none
    }

    @media screen and (max-width:650px) {
        .layout-smg-county-locations-grid .column-grid {
            margin-right: -2em
        }
    }

    .layout-smg-county-locations-grid .column-grid:not(:first-child) {
        margin-top: 3em
    }

    .layout-smg-county-locations-grid .column-item {
        flex: 0 0 25%
    }

    @media screen and (max-width:1200px) {
        .layout-smg-county-locations-grid .column-item {
            flex: 0 0 33.333%
        }
    }

    @media screen and (max-width:850px) {
        .layout-smg-county-locations-grid .column-item {
            flex: 0 0 50%
        }
    }

    @media screen and (max-width:500px) {
        .layout-smg-county-locations-grid .column-item {
            flex: 0 0 20em;
            margin: 0 auto
        }
    }

    .layout-smg-county-locations-grid .column-link {
        display: block;
        box-shadow: 0 20px 20px 0 rgba(51, 51, 51, 0.1);
        margin: 0 4em 3em 0;
        border: 1px solid transparent;
        border-radius: 5px;
        height: calc(100% - 3em);
        background-color: #fff;
        text-decoration: none;
        overflow: hidden;
        transition: all 300ms ease
    }

    @media screen and (max-width:650px) {
        .layout-smg-county-locations-grid .column-link {
            margin-right: 2em
        }
    }

    .layout-smg-county-locations-grid .column-link:hover,
    .layout-smg-county-locations-grid .column-link:focus {
        box-shadow: none;
        border-color: #0095a3
    }

    .layout-smg-county-locations-grid .column-link:hover .bg-image-wrapper::before,
    .layout-smg-county-locations-grid .column-link:hover .bg-image-wrapper::after,
    .layout-smg-county-locations-grid .column-link:focus .bg-image-wrapper::before,
    .layout-smg-county-locations-grid .column-link:focus .bg-image-wrapper::after {
        opacity: 1
    }

    .layout-smg-county-locations-grid .column-link:hover .bg-image-wrapper::after,
    .layout-smg-county-locations-grid .column-link:focus .bg-image-wrapper::after {
        transform: translate(0, -50%)
    }

    .layout-smg-county-locations-grid .bg-image-wrapper {
        position: relative;
        padding-top: 56.25%;
        height: 0
    }

    .layout-smg-county-locations-grid .bg-image-wrapper::before {
        content: "";
        position: absolute;
        display: block;
        display: block;
        left: 0;
        top: 0;
        z-index: 1;
        width: 100%;
        height: 100%;
        background-color: #0095a3;
        opacity: 0;
        transition: opacity 300ms ease-out;
        mix-blend-mode: multiply
    }

    .layout-smg-county-locations-grid .bg-image-wrapper::after {
        content: 'VIEW DETAILS';
        position: absolute;
        left: 0;
        top: 50%;
        z-index: 1;
        width: 100%;
        color: #fff;
        font-weight: 600;
        text-align: center;
        letter-spacing: .1em;
        white-space: nowrap;
        transform: translate(0, calc(-50% + 1em));
        opacity: 0;
        transition: all 300ms ease
    }

    .layout-smg-county-locations-grid .column-link-inner {
        display: grid;
        grid-gap: 1em;
        padding: 1em
    }

    .layout-smg-county-locations-grid .icon-row {
        position: relative;
        padding-left: 1.75em
    }

    .layout-smg-county-locations-grid .icon-row::before {
        content: "";
        position: absolute;
        display: block;
        mask-position: center;
        mask-size: contain;
        mask-repeat: no-repeat;
        -webkit-mask-position: center;
        -webkit-mask-size: contain;
        -webkit-mask-repeat: no-repeat;
        top: .25em;
        left: 0;
        width: 1em;
        height: 1em;
        background-color: var(--accent1-hex)
    }

    .layout-smg-county-locations-grid .icon-map-marker::before {
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-map-marker.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-map-marker.svg")
    }

    .layout-smg-county-locations-grid .icon-phone::before {
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/phone.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/phone.svg")
    }

    .layout-smg-county-locations-grid .patient-info {
        color: var(--accent1-hex);
        font-weight: 600;
        text-transform: uppercase
    }

    .layout-smg-physicians .column-grid {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        margin: 0 -4em -3em 0;
        list-style: none
    }

    @media screen and (max-width:1200px) {
        .layout-smg-physicians .column-grid {
            margin: 0 -3em -3em 0
        }
    }

    .layout-smg-physicians .column-grid:not(:first-child) {
        margin-top: 3em
    }

    .layout-smg-physicians .column-item {
        flex: 0 0 25%
    }

    @media screen and (max-width:1200px) {
        .layout-smg-physicians .column-item {
            flex: 0 0 33.333%
        }
    }

    @media screen and (max-width:850px) {
        .layout-smg-physicians .column-item {
            flex: 0 0 50%
        }
    }

    @media screen and (max-width:500px) {
        .layout-smg-physicians .column-item {
            flex: 0 0 20em;
            margin: 0 auto
        }
    }

    .layout-smg-physicians .column-link {
        display: block;
        margin: 0 4em 3em 0;
        clip-path: inset(0 0 0 0 round 5px);
        padding-top: 110%;
        color: #fff;
        text-decoration: none;
        overflow: hidden
    }

    @media screen and (max-width:1200px) {
        .layout-smg-physicians .column-link {
            margin: 0 3em 3em 0
        }
    }

    .layout-smg-physicians .column-link:hover .column-link-inner,
    .layout-smg-physicians .column-link:focus .column-link-inner {
        transform: translate3d(0, 0, 0)
    }

    .layout-smg-physicians .column-link:hover .column-link-inner::after,
    .layout-smg-physicians .column-link:focus .column-link-inner::after {
        transform: scale3d(1, 1, 1)
    }

    .layout-smg-physicians .column-link-inner {
        position: absolute;
        left: 0;
        bottom: 0;
        z-index: 1;
        display: grid;
        padding: .5em 1.5em 1.5em;
        width: 100%;
        transform: translate3d(0, 2em, 0);
        transition: transform 450ms cubic-bezier(0.19, 1, 0.22, 1)
    }

    @media screen and (max-width:1200px) {
        .layout-smg-physicians .column-link-inner {
            padding: .5em 1em 1.5em
        }
    }

    .layout-smg-physicians .column-link-inner::after {
        content: "";
        display: block;
        mask-position: center;
        mask-size: contain;
        mask-repeat: no-repeat;
        -webkit-mask-position: center;
        -webkit-mask-size: contain;
        -webkit-mask-repeat: no-repeat;
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-arrow-right.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-arrow-right.svg");
        margin-top: 1em;
        width: .875em;
        height: .875em;
        background-color: currentColor;
        transform: scale3d(1, 0, 1);
        transform-origin: 100% 100%;
        transition: transform 350ms ease
    }

    .layout-smg-physicians .column-title {
        font-size: 1.25em;
        font-weight: 600;
        line-height: 1.25
    }

    .layout-smg-physician-testimonials .content-container {
        margin-right: auto;
        margin-left: auto;
        max-width: 1000px
    }

    .layout-smg-physician-testimonials .carousel {
        position: relative;
        padding: 5em
    }

    @media screen and (max-width:850px) {
        .layout-smg-physician-testimonials .carousel {
            padding: 3em 0
        }
    }

    .layout-smg-physician-testimonials .carousel::before {
        content: "";
        position: absolute;
        display: block;
        left: 0;
        top: 0;
        border-radius: 500px 0 0 500px;
        width: 110%;
        height: 100%;
        background-image: linear-gradient(to right, rgba(var(--primary-light), 0.5) 0, rgba(255, 255, 255, 0) 100%)
    }

    @media screen and (max-width:850px) {
        .layout-smg-physician-testimonials .carousel::before {
            left: -2em;
            border-radius: unset
        }
    }

    .layout-smg-physician-testimonials .carousel:not(:first-child) {
        margin-top: 3em
    }

    .layout-smg-physician-testimonials .carousel-control {
        position: absolute
    }

    @media screen and (min-width:851px) {
        .layout-smg-physician-testimonials .carousel-control {
            top: 50%;
            border: 2px solid rgba(var(--primary-light), 0.5);
            background-color: #fff;
            transform: translate(0, -50%)
        }

        .layout-smg-physician-testimonials .carousel-control:hover,
        .layout-smg-physician-testimonials .carousel-control:focus {
            border-color: currentColor
        }
    }

    .layout-smg-physician-testimonials .prev {
        right: 3em
    }

    @media screen and (min-width:851px) {
        .layout-smg-physician-testimonials .prev {
            left: 0;
            transform: translate(-50%, -50%)
        }
    }

    .layout-smg-physician-testimonials .next {
        right: 0
    }

    @media screen and (min-width:851px) {
        .layout-smg-physician-testimonials .next {
            transform: translate(50%, -50%)
        }
    }

    .layout-smg-physician-testimonials .slide {
        grid-column: 1;
        grid-row: 1
    }

    @media screen and (min-width:601px) {
        .layout-smg-physician-testimonials .slide {
            align-items: center;
            grid-template-columns: 1fr 4fr;
            grid-gap: 3em
        }
    }

    .layout-smg-physician-testimonials .slide:nth-last-child(2) .image-wrapper {
        position: relative;
        border-color: #0095a3
    }

    .layout-smg-physician-testimonials .slide:nth-last-child(2) .image-wrapper::after {
        content: "";
        position: absolute;
        display: block;
        mask-position: center;
        mask-size: contain;
        mask-repeat: no-repeat;
        -webkit-mask-position: center;
        -webkit-mask-size: contain;
        -webkit-mask-repeat: no-repeat;
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/quote.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/quote.svg");
        top: -1.5rem;
        right: -1rem;
        width: 3.875em;
        height: 3.875em;
        background-color: #0095a3
    }

    .layout-smg-physician-testimonials .slide[data-active="true"] .image-item {
        opacity: 1;
        visibility: visible
    }

    .layout-smg-physician-testimonials .slide[data-active="true"] .content-wrapper {
        visibility: visible;
        transition: visibility 600ms
    }

    .layout-smg-physician-testimonials .slide[data-active="true"] .content-wrapper>* {
        opacity: 1;
        transform: translate3d(0, 0, 0);
        transition: opacity 600ms, transform 1200ms cubic-bezier(0.19, 1, 0.22, 1)
    }

    .layout-smg-physician-testimonials .slide[data-active="true"] .content-wrapper .text-area {
        transition-delay: 150ms
    }

    .layout-smg-physician-testimonials .slide[data-active="true"] .content-wrapper .attribution {
        transition-delay: 250ms
    }

    .layout-smg-physician-testimonials .image-wrapper {
        position: relative;
        border-radius: 50%;
        width: 225px;
        height: 225px;
        align-self: center;
        justify-self: center
    }

    .layout-smg-physician-testimonials .image-item {
        top: 12px;
        border: 10px solid #0095a3;
        border-radius: 50%;
        visibility: hidden;
        opacity: 0;
        transition: visibility 800ms ease, opacity 550ms ease-in-out
    }

    .layout-smg-physician-testimonials .content-wrapper {
        visibility: hidden
    }

    .layout-smg-physician-testimonials .content-wrapper>* {
        opacity: 0
    }

    .layout-smg-physician-testimonials .testimonial-title {
        box-shadow: none;
        transform: translate3d(0, 2ch, 0)
    }

    .layout-smg-physician-testimonials .text-area,
    .layout-smg-physician-testimonials .attribution {
        transform: translate3d(0, 40px, 0)
    }

    .layout-smg-physician-testimonials .attribution {
        display: grid;
        grid-auto-flow: column;
        grid-gap: 1.5em;
        align-items: center;
        justify-content: flex-start;
        margin-top: 1.5em;
        color: #0095a3;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .1em
    }

    .layout-smg-physician-testimonials .attribution::before {
        content: "";
        width: 2.25em;
        height: 2px;
        background-color: currentColor
    }

    .layout-smg-physician-testimonials .slide-count {
        display: none
    }

    .layout-smg-physician-search {
        padding: 0
    }

    .layout-smg-physician-search+section {
        margin-top: 3em
    }

    .layout-smg-physician-search .search-results-container {
        position: relative;
        margin-top: 4em;
        min-height: 7em
    }

    .layout-smg-physician-search .search-results-count {
        font-size: 1.2em
    }

    .layout-smg-physician-search .count {
        font-weight: 600
    }

    .layout-smg-physician-search .search-results-wrapper {
        margin-top: 3em
    }

    @media screen and (min-width:1200px) {
        .layout-smg-physician-search .search-results-wrapper {
            padding: 0 3em
        }
    }

    .layout-smg-physician-search .result-item-wrapper {
        display: grid;
        grid-gap: 1em;
        justify-content: space-between;
        border-bottom: 1px solid rgba(var(--content), 0.25);
        padding: 1.5em 1em;
        opacity: 1;
        animation: fadeIn 850ms ease
    }

    @media screen and (min-width:851px) {
        .layout-smg-physician-search .result-item-wrapper {
            grid-template-columns: 6fr 4fr;
            grid-gap: 2em
        }
    }

    .layout-smg-physician-search .result-item-wrapper:first-of-type {
        border-top: 1px solid rgba(var(--content), 0.25)
    }

    .layout-smg-physician-search .results-text {
        border-color: transparent
    }

    .layout-smg-physician-search .column-title {
        display: inline-block;
        margin-bottom: .5rem;
        border-bottom: 1px solid transparent;
        font-family: var(--heading-font);
        line-height: 1.25;
        font-size: 1.2em;
        text-decoration: none;
        transition: all 300ms
    }

    .layout-smg-physician-search .column-title:hover,
    .layout-smg-physician-search .column-title:focus {
        border-color: currentColor
    }

    .layout-smg-physician-search .column-specialty {
        text-transform: capitalize
    }

    .layout-smg-physician-search .column-2-row {
        display: grid;
        grid-gap: .5em;
        justify-content: space-between
    }

    @media screen and (min-width:851px) {
        .layout-smg-physician-search .column-2-row {
            grid-template-columns: auto auto;
            grid-gap: 2em
        }
    }

    .layout-smg-physician-search .column-2-row:not(:first-child) {
        margin-top: .25em
    }

    @media screen and (max-width:850px) {
        .layout-smg-physician-search .column-2-row:not(:first-child) {
            margin-top: .75em
        }
    }

    .layout-smg-physician-search .column-link-wrapper {
        position: relative;
        margin-left: 1em
    }

    .layout-smg-physician-search .column-link-wrapper::before {
        content: "";
        position: absolute;
        display: block;
        top: .4em;
        left: -1em;
        border-top: 5px solid transparent;
        border-left: 7px solid var(--accent1-hex);
        border-bottom: 5px solid transparent;
        border-radius: 2px;
        width: 0;
        height: 0
    }

    .layout-smg-physician-search .column-link {
        border-bottom: 1px solid transparent;
        text-decoration: none;
        transition: all 300ms
    }

    .layout-smg-physician-search .column-link.office {
        color: var(--accent1-hex)
    }

    .layout-smg-physician-search .column-link.tel {
        white-space: nowrap
    }

    .layout-smg-physician-search .column-link:hover,
    .layout-smg-physician-search .column-link:focus {
        border-color: currentColor
    }

    .layout-smg-physician-search .office {
        font-weight: 500
    }

    @keyframes fadeIn {
        from {
            opacity: 0
        }
    }

    .layout-smg-image-slider .content-container {
        margin-right: auto;
        margin-left: auto;
        max-width: 1000px
    }

    .layout-smg-image-slider .gallery-section:not(:first-child) {
        margin-top: 3em
    }

    .layout-smg-image-slider .gallery-wrapper {
        display: flex;
        padding: 0 0 2em;
        overflow-x: auto;
        overscroll-behavior-x: contain;
        scroll-snap-type: x mandatory
    }

    .layout-smg-image-slider .gallery-wrapper:focus+.hidden-focus-hint {
        display: block;
        opacity: 1
    }

    .layout-smg-image-slider .gallery-wrapper::-webkit-scrollbar {
        height: 1em
    }

    .layout-smg-image-slider .gallery-wrapper::-webkit-scrollbar-track {
        background-color: transparent;
        -webkit-box-shadow: none
    }

    .layout-smg-image-slider .gallery-wrapper::-webkit-scrollbar-thumb {
        border-radius: 100px;
        box-shadow: inset 0 0 10px 10px rgba(var(--content), 0.25);
        border: 5px solid transparent;
        outline: 0
    }

    .layout-smg-image-slider .gallery-wrapper::-webkit-scrollbar-button {
        display: none
    }

    .layout-smg-image-slider .image-wrapper {
        margin-right: 1em;
        flex: 0 0 calc(33.333% - .98em);
        position: relative;
        padding-top: 25%;
        height: 0
    }

    @media screen and (max-width:700px) {
        .layout-smg-image-slider .image-wrapper {
            flex: 0 0 calc(50% - 1em);
            padding-top: 30%
        }
    }

    @media screen and (max-width:450px) {
        .layout-smg-image-slider .image-wrapper {
            flex: 0 0 calc(100% - 1em);
            padding-top: 56.25%
        }
    }

    .layout-smg-image-slider .image-item {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        -o-object-fit: cover;
        object-fit: cover
    }

    .layout-smg-image-slider .modal-btn {
        position: absolute;
        right: 0;
        bottom: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        opacity: 0;
        transition: opacity 300ms ease
    }

    @media screen and (max-width:500px) {
        .layout-smg-image-slider .modal-btn {
            width: 3em;
            height: 3em;
            right: .5em;
            bottom: .5em;
            font-size: .875em;
            background-color: transparent;
            opacity: 1
        }
    }

    .layout-smg-image-slider .modal-btn::before {
        content: "";
        position: absolute;
        display: block;
        left: 50%;
        top: 50%;
        border-radius: 50%;
        width: 3em;
        height: 3em;
        background-color: #fff;
        transform: translate(-50%, -50%)
    }

    .layout-smg-image-slider .modal-btn::after {
        content: "";
        position: absolute;
        display: block;
        left: 50%;
        top: 50%;
        width: 1.25em;
        height: 1.25em;
        mask-position: center;
        mask-size: contain;
        mask-repeat: no-repeat;
        -webkit-mask-position: center;
        -webkit-mask-size: contain;
        -webkit-mask-repeat: no-repeat;
        mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-search-plus.svg");
        -webkit-mask-image: url("https://octanecdn.com/summitmedicalcom/images/svg/icon-search-plus.svg");
        background-color: #0095a3;
        transform: translate(-50%, -50%)
    }

    .layout-smg-image-slider .modal-btn:hover,
    .layout-smg-image-slider .modal-btn:focus {
        opacity: 1
    }

    .layout-smg-image-slider .hidden-hint {
        position: absolute;
        left: 50%;
        bottom: 0;
        display: none;
        width: 100%;
        background-color: #fff;
        color: rgba(var(--content), 0.5);
        text-align: center;
        transform: translate(-50%, 100%);
        opacity: 0;
        animation: fadeIn 300ms ease-in
    }

    .high-contrast .layout-smg-image-slider .hidden-hint {
        color: var(--content-hex)
    }

    .layout-smg-image-slider .hidden-swipe-hint.active {
        display: block;
        opacity: 1
    }

    .layout-smg-image-slider .hidden-swipe-hint.active+.layout-smg-image-slider .hidden-swipe-hint.active {
        display: none
    }

    .layout-smg-image-slider .btn-wrapper:not(:first-child) {
        margin-top: 3em
    }

    .layout-smg-location-search .heading-wrapper {
        display: flex
    }

    @media screen and (max-width:850px) {
        .layout-smg-location-search .heading-wrapper {
            flex-wrap: wrap
        }
    }

    .layout-smg-location-search .main-title {
        flex: 1 0 35%;
        max-inline-size: 20ch
    }

    @media screen and (min-width:851px) {
        .layout-smg-location-search .main-title {
            margin-right: 2em
        }
    }

    .layout-smg-location-search .search-bar {
        margin-top: 3em;
        padding: 1em 0;
        background-color: var(--primary-light-hex)
    }

    .high-contrast .layout-smg-location-search .search-bar {
        background-color: var(--accent3-hex)
    }

    .layout-smg-location-search .dynamix-form {
        margin: 0
    }

    .layout-smg-location-search .legend {
        margin: 0 0 1em 0
    }

    @media screen and (min-width:1399px) {
        .layout-smg-location-search .legend {
            float: left;
            margin: 0 1em 0 0
        }
    }
</style>

<main>
    <section class="become-client-bnner portal-opportunities-sec">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="become-bnner-text-area">
                        <h2 class="inner-sec-title">
                            Notice of Privacy Practices for <br> Protected Health Information
                        </h2>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="privacy-sec" style="background-color:#fff !important;">
        <div class="container">
            <div class="row justify-content-center">
                <!-- <div class="col-lg-12">
                    <div class="privacy-content">
                        <h2>TeleMate Health Privacy Officer</h2>
                        <p>1101 Donelson Ave #424</p>
                        <p>Old Hickory, TN 37138</p>
                        <p><a href="tel:8776319660">877-631-9660</a> ext. 6</p>
                        <p><a href="mailto:privacyoffice@telematehealth.com">privacyoffice@telematehealth.com</a></p>
                    </div>
                </div> -->
                <div class="col-12 col-lg-9">
                    <main class="main-content-wrapper">
                        <div class="cards ">
                            <section class="layout-smg-accordion-content">
                                <div class="width-container">
                                    <div class="content-container">

                                        <h4 style="text-align: center;"><span style="word-spacing: normal; color: rgb(68, 68, 68);"><strong>This notice describes how Medical information about you may be used and disclosed and how you can get access to this information. Please review it carefully.</strong></span></h4>

                                        <p align="center"><span style="text-decoration-line: underline; word-spacing: normal;">Telemate Health INC. ("Telemate Health") is permitted by federal privacy laws to make uses and disclosures of your health information for purposes of treatment, payment, and health care operations. Protected health information is the information we create and obtain in providing our services to you. Such information may include documenting your symptoms, examination and test results, diagnoses, treatment, and applying for future care or treatment. It also includes billing documents for those services.</span><br></p>
                                    </div>
                                    <div class="accordion-wrapper">
                                        <details class="details">
                                            <summary class="summary simplewys">
                                                <span class="toggle"></span>
                                                Example of uses of your health information for <u>treatment</u> purposes are:
                                            </summary>
                                            <div class="accordion-content content-container">
                                                <ul>
                                                    <li>During the course of your treatment, the physician determines he/she will need to consult with another specialist in the area. He/she will share the information with such specialist and obtain his/her input.</li>
                                                </ul>
                                            </div>
                                        </details>
                                        <details class="details">
                                            <summary class="summary simplewys">
                                                <span class="toggle"></span>
                                                Example of use of your health information for&nbsp;<u>payment</u>&nbsp;purposes:
                                            </summary>
                                            <div class="accordion-content content-container">
                                                <ul>
                                                    <li>We submit requests for payment to your health insurance company. The health insurance company or business associate helping us obtain payment requests information from us regarding your medical care given. We will provide information to them about you and the care given.</li>
                                                </ul>
                                            </div>
                                        </details>
                                        <details class="details">
                                            <summary class="summary simplewys">
                                                <span class="toggle"></span>
                                                Example of Use of Your Information for&nbsp;<u>Health Care Operations</u>:<ul></ul>
                                            </summary>
                                            <div class="accordion-content content-container">
                                                <ul>
                                                    <li>We may obtain services from business associates such as quality assessment, quality improvement, outcome evaluation, protocol and clinical guidelines development, training programs, credentialing, medical review, legal services, and insurance. We will share information about you with such business associates as necessary to obtain these services.</li>
                                                </ul>
                                            </div>
                                        </details>
                                    </div>
                                </div>
                            </section>
                            <section class="layout-smg-accordion-content">
                                <div class="width-container" data-animation="inview-cascade-fade-up">
                                    <div class="content-container">
                                        <h2 style="text-align: center;"><strong>Your Health Information Rights</strong></h2>

                                        <p>The health and billing records we maintain are the physical property of Telemate. You have the following rights with respect to your Protected Health Information</p>
                                    </div>
                                    <div class="accordion-wrapper">
                                        <details class="details">
                                            <summary class="summary simplewys">
                                                <span class="toggle"></span>
                                                A List of Your Rights
                                            </summary>
                                            <div class="accordion-content content-container">
                                                <ol>
                                                    <li>Request a restriction on certain uses and disclosures of your health information by delivering the request in writing to our office&mdash;we are not required to grant the request but we will comply with any request granted;</li>
                                                    <li>Obtain a paper copy of the Notice of Privacy Practices for Protected Health Information ("Notice") by making a request at our office;</li>
                                                    <li>Right to inspect and copy your health record and billing record&mdash;you may exercise this right by delivering the request in writing to our office using the form we provide to you upon request; appeal a denial of access to your protected health information except in certain Circumstances;</li>
                                                    <li>Right to request that your health care record be amended to correct incomplete or incorrect information by delivering a written request to our office using the form we provide to you upon request. (The physician or other health care provider is not required to make such amendments); you may file a statement of disagreement if your amendment is denied, and require that the request for amendment and any denial be attached in all future disclosures of your protected health information;</li>
                                                    <li>Right to receive an accounting of disclosures of your health information as required to be maintained by law by delivering a written request to our office using the form we provide to you upon request. An accounting will not include internal uses of information for treatment, payment, or operations, disclosures made to you or made at your request, or disclosures made to family members or friends in the course of providing care;</li>
                                                    <li>Right to confidential communication by requesting that communication of your health information be made by alternative means or at an alternative location by delivering the request in writing to our office using the form we give you upon request; and,</li>
                                                </ol>
                                            </div>
                                        </details>
                                        <details class="details">
                                            <summary class="summary simplewys">
                                                <span class="toggle"></span>
                                                To Exercise Your Rights
                                            </summary>
                                            <div class="accordion-content content-container">
                                                <p>If you want to exercise any of the above rights, please contact Telemate Health Privacy Officer in person or in writing, during normal hours. He will provide you with assistance on the steps to take to exercise your rights.<br></p>
                                            </div>
                                        </details>
                                    </div>
                                </div>
                            </section>
                            <section class="layout-smg-accordion-content">
                                <div class="width-container" data-animation="inview-cascade-fade-up">
                                    <div class="content-container">
                                        <h2 style="text-align: center;"><strong>Telemate's Responsibilities</strong></h2>
                                    </div>
                                    <div class="accordion-wrapper">
                                        <details class="details">
                                            <summary class="summary simplewys">
                                                <span class="toggle"></span>
                                                We Are Required To:
                                            </summary>
                                            <div class="accordion-content content-container">
                                                <p>Telemate is required to:</p>

                                                <ul>
                                                    <li>Maintain the privacy of your health information as required by law;</li>
                                                    <li>Provide you with a notice as to our duties and privacy practices as to the information we collect and maintain about you;</li>
                                                    <li>Abide by the terms of this Notice;</li>
                                                    <li>Notify you if we cannot accommodate a requested restriction or request; and</li>
                                                    <li>Accommodate your reasonable requests regarding methods to communicate health information with you.</li>
                                                    <li>Accommodate your request for an accounting of disclosures.</li>
                                                    <li>Notify you in the event there is a breach of unsecured protected health information.</li>
                                                </ul>
                                            </div>
                                        </details>
                                        <details class="details">
                                            <summary class="summary simplewys">
                                                <span class="toggle"></span>
                                                We Reserve The Right To:
                                            </summary>
                                            <div class="accordion-content content-container">
                                                <p>We reserve the right to amend, change, or eliminate provisions in our privacy practices and access practices and to enact new provisions regarding the protected health information we maintain. If our information practices change, we will amend our Notice. You are entitled to receive a revised copy of the Notice by calling and requesting a copy of our "Notice" or by visiting our office and picking up a copy.<br></p>
                                            </div>
                                        </details>
                                    </div>
                                </div>
                            </section>
                            <section class="layout-smg-full-width-content center-aligned">
                                <div class="width-container grid-container" data-animation="inview-cascade-fade-up">
                                    <div class="content-container">
                                        <h2 style="text-align: center;"><strong>To Request Information or File a Complaint</strong></h2>

                                        <p><span style="color: rgb(106, 106, 106); word-spacing: normal;">If you have questions, would like additional information, or want to report a problem regarding the handling of your information, you may contact:</span></p>
                                        <div class="privacy-content">
                                            <h2>TeleMate Health Privacy Officer</h2>
                                            <p>1101 Donelson Ave #424</p>
                                            <p>Old Hickory, TN 37138</p>
                                            <p><a href="tel:8776319660">877-631-9660</a> ext. 6</p>
                                            <p><a href="mailto:privacyoffice@telematehealth.com">privacyoffice@telematehealth.com</a></p>
                                        </div>

                                        <p align="center">Additionally, if you believe your privacy rights have been violated, you may file a written complaint at our office by delivering the written complaint to the Privacy Officer. You may also file a complaint by mailing it or e-mailing it to the Secretary of Health and Human Services

                                            We cannot, and will not, require you to waive the right to file a complaint with the Secretary of Health and Human Services (HHS) as a condition of receiving treatment from the office.

                                            We cannot, and will not, retaliate against you for filing a complaint with the Secretary of Health and Human Services.</p>
                                    </div>
                                </div>
                            </section>
                            <section class="layout-smg-accordion-content">
                                <div class="width-container" data-animation="inview-cascade-fade-up">
                                    <div class="content-container">
                                        <h3><strong>Following is a list of other uses and disclosures allowed by the Privacy Rule:</strong></h3>
                                    </div>
                                    <div class="accordion-wrapper">
                                        <details class="details">
                                            <summary class="summary simplewys">
                                                <span class="toggle"></span>
                                                Patient Contact<br>
                                            </summary>
                                            <div class="accordion-content content-container">We may contact you to provide you with appointment reminders, with information about treatment alternatives, or with information about other health-related benefits and services that may be of interest to you. We may contact you as part of a fund raising effort.</div>
                                        </details>
                                        <details class="details">
                                            <summary class="summary simplewys">
                                                <span class="toggle"></span>
                                                Notification - Opportunity to Agree or Object
                                            </summary>
                                            <div class="accordion-content content-container">Unless you object we may use or disclose your protected health information to notify, or assist in notifying, a family member, personal representative, or other person responsible for your care, about your location, and about your general condition, or your death.<br><br>
                                                <p><strong>Communication with Family</strong> - Using our best judgment, we may disclose to a family member, other relative, close personal friend, or any other person you identify, health information relevant to that person's involvement in your care or in payment for such care if you do not object or in an emergency.</p>

                                                <p>We may use and disclose your protected health information to assist in disaster relief efforts.</p>

                                                <p>Opportunity to Agree or Object Not Required</p>
                                            </div>
                                        </details>
                                    </div>
                                </div>
                            </section>
                            <section class="layout-smg-accordion-content">
                                <div class="width-container" data-animation="inview-cascade-fade-up">
                                    <div class="content-container">
                                        <p></p>
                                        <h2 style="text-align: center;"><strong>SMS Texting Terms &amp; Conditions</strong></h2>

                                        <p>This texting terms and conditions applies when you give
                                            prior express consent to get text messages from Telemate Health Group.
                                            Text messaging may include one-time or recurring texts related to one or more
                                            of the following programs:<o:p></o:p>
                                        </p>
                                    </div>
                                    <div class="accordion-wrapper">
                                        <details class="details">
                                            <summary class="summary simplewys">
                                                <span class="toggle"></span>
                                                <strong>Healthcare Reminders</strong>
                                            </summary>
                                            <div class="accordion-content content-container">
                                                <!-- <p>Messages
                                                    may include reminders such as preventive health screens, flu shots, mammograms,
                                                    etc.</p> -->
                                                <p>Messages may include medication, appointment or device reading reminders and notifications of missed calls from your TeleMate Health nurse or provider. </p>
                                            </div>
                                        </details>
                                        <details class="details">
                                            <summary class="summary simplewys">
                                                <span class="toggle"></span>
                                                <strong>Medication Reminders</strong>
                                            </summary>
                                            <div class="accordion-content content-container">
                                                <p>













                                                    Specific
                                                    or general reminders when it's time to take your medication.</p>
                                            </div>
                                        </details>
                                        <details class="details">
                                            <summary class="summary simplewys">
                                                <span class="toggle"></span>
                                                <strong>Claims, Billing, &amp; Payment</strong>
                                            </summary>
                                            <div class="accordion-content content-container">
                                                <p>













                                                    Messages
                                                    may include notifications that a claim has been processed, or payment is due.</p>
                                            </div>
                                        </details>
                                        <details class="details">
                                            <summary class="summary simplewys">
                                                <span class="toggle"></span>
                                                <strong>Programs &amp; Services</strong>
                                            </summary>
                                            <div class="accordion-content content-container">
                                                <!-- <p> Messages
                                                    may include information about programs or services that are related to your
                                                    existing healthcare treatment plan/options such as: diabetes, heart conditions,
                                                    cancer care, wellness, weight management, quit smoking, patient status, waiting
                                                    room notifications, etc.</p> -->
                                                <p> Messages
                                                    may include information about programs or services that are related to your
                                                    existing healthcare treatment plan/options related to your chronic conditions, management, and preventative education and intervention</p>
                                            </div>
                                        </details>
                                    </div>
                                </div>
                            </section>
                            <section class="layout-smg-full-width-content center-aligned">
                                <div class="width-container grid-container" data-animation="inview-cascade-fade-up">
                                    <div class="content-container">
                                        <p>The only way to end text messages for a specific texting
                                            program is to reply STOP. You understand and approve that replying STOP to one
                                            texting program will not opt you out of all programs that you are enrolled in.
                                            You must reply STOP to each texting program for which you no longer want to
                                            participate.<o:p></o:p>
                                        </p>

                                        <p>After you send STOP to us, we may send you a message to make
                                            sure that you no longer want to get text messages from that particular program.
                                            After this, you will no longer get text messages from us from that texting
                                            program. If you want to join again, just sign up as you did the first time, and
                                            we will start sending text messages to you from the programs you requested.
                                            Message frequency varies.<span> </span>Message and
                                            data rates may apply.<o:p></o:p>
                                        </p>

                                        <p>



















                                        </p>

                                        <p><strong>No mobile opt-in or text message consent will be shared
                                                with third parties for marketing purposes.</strong></p>
                                    </div>
                                </div>
                            </section>
                            <section class="layout-smg-accordion-content">
                                <div class="width-container">
                                    <div class="content-container">
                                        <ul>
                                            <h2 style="text-align: center;"><strong>Other Uses and Disclosures</strong></h2>

                                            <li>Other uses and disclosures besides those identified in this Notice will be made only as otherwise authorized by law or with your written authorization which you may revoke except to the extent information or action has already been taken.</li>
                                        </ul>

                                        <h2 style="text-align: center; "><strong>Website</strong></h2>

                                        <ul>
                                            <li>If we maintain a website that provides information about our entity, this Notice will be on the website. Please go to <a href="https://telematehealth.com/">https://telematehealth.com</a>.</li>
                                        </ul>

                                        <p><br></p>
                                    </div>
                                    <div class="accordion-wrapper">
                                        <details class="details">
                                            <summary class="summary simplewys">
                                                <span class="toggle"></span>
                                                USES AND DISCLOSURES REQUIRING YOUR AUTHORIZATION
                                            </summary>
                                            <div class="accordion-content content-container">
                                                <!-- <p align="center">Psychotherapy notes- authorization must be obtained for any use or disclosure of psychotherapy notes except to carry out Treatment, Payment, or Operations or to defend ourselves in a legal action brought by the subject of the notes.<br></p> -->
                                                <ul>
                                                    <li>Marketing- authorization must be obtained except if the communication is in the form of a face-to-face communication or in the form of a promotional gift by your healthcare provider.</li>
                                                    <li>Sale- authorization must be obtained prior to any disclosure for the sale of protected health information.</li>
                                                </ul>
                                            </div>
                                        </details>
                                    </div> 
                                </div>
                            </section>
                        </div>
                    </main>
                </div>
            </div>
        </div>
    </div>
</main>

<?php
include 'footer.php'
?> 