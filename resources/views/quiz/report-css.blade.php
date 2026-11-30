.report { color: #1c1914; font-family: "Outfit", "Avenir Next", sans-serif; }
.report h2 { font-family: "Fraunces", Georgia, serif; font-weight: 560; letter-spacing: -.03em; line-height: 1.05; margin: 0 0 .6rem; font-size: 1.7rem; }
.report p { margin: 0; }
.report-hero {
    background: #143d28; color: #f6f1e6; border-radius: 28px;
    padding: 1.6rem 1.7rem 1.5rem; display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem;
    position: relative; overflow: hidden;
}
.report-hero:after {
    content: ""; position: absolute; right: -50px; bottom: -70px;
    width: 180px; height: 180px; border-radius: 50%; background: rgba(227,163,34,.22);
}
.report-kicker { letter-spacing: .16em; text-transform: uppercase; font-size: .72rem; font-weight: 650; }
.report-hero .report-kicker { color: #d7ecdf; }
.report-label { margin-top: .8rem; font-size: 1rem; color: #e7dfd0; }
.report-number {
    font-family: "Fraunces", Georgia, serif; font-weight: 560; letter-spacing: -.04em;
    font-size: clamp(3.4rem, 7vw, 5.4rem); line-height: .9; margin: .35rem 0 .7rem;
}
.report-number span { display: block; font-family: "Outfit", "Avenir Next", sans-serif; font-size: .95rem; letter-spacing: .08em; text-transform: uppercase; font-weight: 650; color: #e3a322; margin-top: .35rem; }
.report-goal { max-width: 28rem; color: #efe8da; }
.report-date { position: relative; z-index: 1; font-size: .85rem; letter-spacing: .08em; text-transform: uppercase; color: #d9d0c0; }
.report-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: .8rem; margin-top: .8rem; }
.report-stats div { background: #fffdf8; border: 1px solid #e4dccb; border-radius: 18px; padding: 1rem 1.05rem; }
.report-stats p { letter-spacing: .12em; text-transform: uppercase; font-size: .72rem; font-weight: 650; color: #6f685d; }
.report-stats strong { display: block; font-family: "Fraunces", Georgia, serif; font-size: 2.1rem; font-weight: 560; letter-spacing: -.03em; margin: .25rem 0 .15rem; }
.report-stats span { color: #6f685d; font-size: .9rem; }
.report-block { margin-top: 1.3rem; }
.report-steps { list-style: none; margin: 0; padding: 0; }
.report-steps li {
    display: grid; grid-template-columns: 2rem 1fr auto; gap: .8rem; align-items: center;
    padding: .75rem 0; border-top: 1px solid #e4dccb;
}
.report-steps span {
    width: 2rem; height: 2rem; border-radius: 50%; background: #1f6a45; color: white;
    display: grid; place-items: center; font-family: "Fraunces", Georgia, serif;
}
.report-steps strong { display: block; }
.report-steps p { color: #3c3832; font-size: .95rem; }
.report-steps em { font-style: normal; font-weight: 650; white-space: nowrap; }
.report-split { display: grid; grid-template-columns: 1.05fr .95fr; gap: .8rem; align-items: start; }
.report-facts { margin: 0; }
.report-facts div { display: grid; grid-template-columns: 7.2rem 1fr; gap: .6rem; padding: .55rem 0; border-top: 1px solid #e4dccb; }
.report-facts dt { color: #6f685d; }
.report-facts dd { margin: 0; }
.report-plan { background: #fffdf8; border: 1px solid #e4dccb; border-top: 4px solid #e3a322; border-radius: 18px; padding: 1.1rem 1.15rem; margin-top: 1.3rem; }
.report-plan .report-kicker { color: #8a5a12; }
.report-plan h2 { margin-top: .35rem; }
.report-plan p { margin-top: .45rem; color: #3c3832; }
.report-range { color: #1c1914; }
.report-plan ul { list-style: none; margin: .8rem 0 0; padding: 0; }
.report-plan li { display: flex; justify-content: space-between; gap: 1rem; padding: .55rem 0; border-top: 1px solid #e4dccb; }
.report-plan small { font-weight: 380; color: #6f685d; }
@@media (max-width: 860px) {
    .report-stats, .report-split, .report-steps li, .report-facts div { grid-template-columns: 1fr; }
    .report-steps em { white-space: normal; }
    .report-hero { flex-direction: column; }
}
