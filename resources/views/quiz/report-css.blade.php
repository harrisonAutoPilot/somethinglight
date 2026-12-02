.report { color: #282827; font-family: "Plus Jakarta Sans", "Avenir Next", sans-serif; }
.report h2 { font-family: "Fraunces", Georgia, serif; font-weight: 500; letter-spacing: -.03em; line-height: 1.05; margin: 0 0 .6rem; font-size: 1.7rem; color: #315331; }
.report p { margin: 0; }
.report-hero {
    background: #c05f3d; color: #eee3d0; border-radius: 28px;
    padding: 1.15rem 1.5rem 1rem; display: block;
    position: relative; overflow: hidden;
}
.report-hero:after {
    content: ""; position: absolute; right: -40px; top: -90px;
    width: 180px; height: 180px; border-radius: 50%; border: 16px solid rgba(239,182,65,.35); background: transparent;
}
.report-hero-top { position: relative; z-index: 1; display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; }
.report-kicker { letter-spacing: .16em; text-transform: uppercase; font-size: .72rem; font-weight: 650; }
.report-hero .report-kicker { color: #efb641; font-family: "Shantell Sans", cursive; letter-spacing: 0; text-transform: none; font-size: .95rem; }
.report-label { position: relative; z-index: 1; margin-top: 0; font-size: 1rem; color: #f6efe4; }
.report-number {
    position: relative; z-index: 1;
    font-family: "Fraunces", Georgia, serif; font-weight: 380; letter-spacing: -.04em;
    font-size: clamp(3.4rem, 7vw, 5.4rem); line-height: .9; margin: .15rem 0 .35rem;
}
.report-number span { display: block; font-family: "Plus Jakarta Sans", "Avenir Next", sans-serif; font-size: .95rem; letter-spacing: .08em; text-transform: uppercase; font-weight: 650; color: #eee3d0; margin-top: .35rem; }
.report-goal { position: relative; z-index: 1; max-width: 18rem; color: #f6efe4; }
.report-date { position: relative; z-index: 1; font-size: .85rem; letter-spacing: .08em; text-transform: uppercase; color: #f3e2cf; }
.report-hero-body { position: relative; z-index: 1; display: flex; align-items: center; gap: 1.5rem; margin-top: .35rem; }
.report-day { flex: 1 1 auto; margin: 0; padding: 0 0 0 1.35rem; border-left: 1px solid rgba(238, 227, 208, .35); }
.report-hero h2 { color: #eee3d0; font-size: 1.4rem; margin: .05rem 0 .15rem; }
.report-hero h2 a { color: inherit; text-decoration: underline; text-underline-offset: .16em; }
.report-day > p { color: #f6efe4; font-size: .9rem; line-height: 1.3; }
.report-day ul { list-style: none; display: flex; gap: 1.25rem; margin: .45rem 0 0; padding: 0; }
.report-day li { display: flex; flex-direction: column; align-items: flex-start; gap: .05rem; padding: 0; border-top: 0; }
.report-day strong { font-family: "Fraunces", Georgia, serif; font-weight: 500; font-size: 1.35rem; letter-spacing: -.02em; }
.report-day small { font-family: "Plus Jakarta Sans", "Avenir Next", sans-serif; font-weight: 400; font-size: .85rem; color: #f3e2cf; margin-left: .2rem; }
.report-stats { display: grid; grid-template-columns: repeat(2, 1fr); gap: .8rem; margin-top: .8rem; }
.report-stats div { background: #f7f3ea; border: 1px solid #e2d3c0; border-radius: 18px; padding: 1rem 1.05rem; }
.report-stats p { letter-spacing: .12em; text-transform: uppercase; font-size: .72rem; font-weight: 650; color: #6d645c; }
.report-stats strong { display: block; font-family: "Fraunces", Georgia, serif; font-size: 2.1rem; font-weight: 500; letter-spacing: -.03em; margin: .25rem 0 .15rem; color: #924e2a; }
.report-stats span { color: #6f685d; font-size: .9rem; }
.report-block { margin-top: 1.3rem; }
.report-steps { list-style: none; margin: 0; padding: 0; }
.report-steps li {
    display: grid; grid-template-columns: 2rem 1fr auto; gap: .8rem; align-items: center;
    padding: .75rem 0; border-top: 1px solid #e4dccb;
}
.report-steps span {
    width: 2rem; height: 2rem; border-radius: 50%; background: #4d7c4e; color: white;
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
.report-plan { background: #f7f3ea; border: 1px solid #e2d3c0; border-top: 4px solid #efb641; border-radius: 18px; padding: 1.1rem 1.15rem; margin-top: 1.3rem; }
.report-plan .report-kicker { color: #924e2a; font-family: "Shantell Sans", cursive; letter-spacing: 0; text-transform: none; }
.report-plan h2 { margin-top: .35rem; }
.report-plan p { margin-top: .45rem; color: #3c3832; }
.report-range { color: #1c1914; }
.report-plan ul { list-style: none; margin: .8rem 0 0; padding: 0; }
.report-plan li { display: flex; justify-content: space-between; gap: 1rem; padding: .55rem 0; border-top: 1px solid #e4dccb; }
.report-plan small { font-weight: 380; color: #6f685d; }
@@media (max-width: 860px) {
    .report-stats, .report-steps li, .report-facts div { grid-template-columns: 1fr; }
    .report-steps em { white-space: normal; }
    .report-hero-top, .report-hero-body { flex-direction: column; align-items: stretch; }
    .report-day { padding: 1rem 0 0; border-left: 0; border-top: 1px solid rgba(238, 227, 208, .35); }
    .report-day ul { flex-direction: column; gap: 0; }
    .report-day li { flex-direction: row; justify-content: space-between; align-items: baseline; padding: .35rem 0; border-top: 1px solid rgba(238, 227, 208, .28); }
}
