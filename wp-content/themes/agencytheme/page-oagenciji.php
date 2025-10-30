<?php

/*
Template Name: O agenciji Page
*/

get_header(); ?>

<style>
    .about-agency-container {
    max-width: 1300px; 
    margin: 20px auto; 
    padding: 10px;
    text-align: left;
    border-radius: 10px;
    }

    .about-agency-content {
        padding: 10px 20px;
    }

    .about-agency-content h2 {
        font-size: 26px;
        color: #222;
        margin-top: 20px;
        border-bottom: 2px solid #d4af37;
        display: inline-block;
        padding-bottom: 5px;
    }

    .about-agency-content p {
        font-size: 18px;
        line-height: 1.8;
        color: #444;
        margin-bottom: 20px;
    }

    .about-agency-content ul {
        padding-left: 30px;
        margin-bottom: 20px;
    }

    .about-agency-content ul li {
        font-size: 18px;
        color: #333;
        margin-bottom: 10px;
        position: relative;
        padding-left: 20px;
    }

    .stats {
        font-size: 20px;
        font-weight: bold;
        color: #222;
        margin: 30px auto;
        text-align: center;
        background: #d4af37;
        padding: 15px;
        border-radius: 8px;
        max-width: 800px; 
    }

    .agency-quote {
        font-style: italic;
        font-size: 22px;
        color: #555;
        border-left: 5px solid #d4af37;
        padding-left: 15px;
        margin: 25px auto;
        max-width: 800px; 
    }

    .contact-call {
        font-size: 20px;
        color: #333;
        font-weight: bold;
        margin-top: 40px;
        text-align: center;
        padding: 15px;
        background: #d4af37;
        border-radius: 8px;
        max-width: 800px; 
        margin-left: auto;
        margin-right: auto;
    }

    @media (max-width: 900px) {
        .about-agency-container {
            padding: 30px;
        }

        .about-agency-content {
            padding: 10px 20px;
        }

        .about-agency-content ul {
            padding-left: 20px;
        }
    }
</style>

<div class="about-agency-container">
    <div class="about-agency-content">
        <h1>O razvojnoj agenciji</h1>
        <p>Naša agencija osnovana je s ciljem pružanja podrške poduzetnicima, inovatorima i lokalnim zajednicama u ostvarivanju održivog razvoja. 
        Kroz niz programa, savjetovanja i strateških projekata, stvaramo povoljan ekosustav za rast i razvoj poslovanja.</p>

        <h2>Naša misija</h2>
        <p><em>Poticati inovacije, osnažiti poduzetnike i povezivati zajednice kroz održive projekte.</em></p>
        <p>Vjerujemo da svaka ideja ima potencijal postati uspješna priča uz pravu podršku i stručno vodstvo.</p>

        <h2>Naša tri glavna stupa razvoja</h2>
        <ul>
            <li><strong>Poduzetništvo i inovacije</strong> – Savjetujemo startupove, male i srednje poduzetnike kroz programe mentorstva i financiranja.</li>
            <li><strong>EU fondovi i projekti</strong> – Pomažemo u apliciranju na nacionalne i međunarodne natječaje.</li>
            <li><strong>Održivost i pametna rješenja</strong> – Fokusirani smo na digitalizaciju, zelene tehnologije i razvoj pametnih gradova.</li>
        </ul>

        <h2>Kako pomažemo?</h2>
        <ul>
            <li>Pružamo stručnu podršku u pripremi i provedbi projekata.</li>
            <li>Spajamo poduzetnike s investitorima i mentorima.</li>
            <li>Organiziramo edukacije, radionice i networking događaje.</li>
            <li>Savjetujemo u vezi s dostupnim potporama i financiranjem.</li>
        </ul>

        <p class="stats">
            Do sada smo pomogli <strong>više od 500 klijenata</strong>, osigurali <strong>preko 10 milijuna eura investicija</strong> i realizirali <strong>više od 200 uspješnih projekata</strong>.
        </p>

        <h2>Vizija budućnosti</h2>
        <p>U narednih 5 godina cilj nam je postati vodeća regionalna razvojna agencija, prepoznata po inovativnim rješenjima, globalnim partnerstvima i održivim projektima.</p>

        <blockquote class="agency-quote">“Razvoj ne dolazi slučajno – mi ga stvaramo zajedno.”</blockquote>

        <p class="contact-call"><strong>Kontaktirajte nas i budite dio promjene!</strong></p>
    </div>
</div>

<?php get_footer(); ?>