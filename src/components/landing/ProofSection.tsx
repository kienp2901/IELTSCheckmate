import { useContentSection } from "@/content"
import { FadeUp, RevealItem, StaggerChildren } from "./motion"

export default function ProofSection() {
  const content = useContentSection("proof")

  return (
    <section className="section section-mint">
      <div className="container">
        <FadeUp>
          <div className="section-head">
            <div className="kicker">{content.kicker}</div>
            <h2>{content.title}</h2>
            <p>{content.description}</p>
          </div>
        </FadeUp>

        <FadeUp delay={0.06}>
          <div className="proof">
            {content.steps.map((step) => (
              <div key={step.title} className={`proof-item${step.tone === "coral" ? " is-after" : ""}`}>
                <b>{step.title}</b>
                <span>{step.desc}</span>
              </div>
            ))}
          </div>
        </FadeUp>

        <StaggerChildren className="proof-cards" stagger={0.1} delayChildren={0.08}>
          <RevealItem className="proof-card">
            <div className="proof-card-head">
              <div>
                <h3>{content.chart_title}</h3>
                <p>{content.chart_sub}</p>
              </div>
              <span className="proof-badge proof-badge-jade">{content.chart_badge}</span>
            </div>

            <div className="proof-chart" aria-hidden>
              {content.chart_bars.map((bar) => (
                <div key={bar.label} className="proof-bar">
                  <strong className={`tone-${bar.tone}`}>{bar.score}</strong>
                  <i className={`tone-${bar.tone}`} style={{ height: bar.height }} />
                  <span>{bar.label}</span>
                </div>
              ))}
            </div>

            <div className="proof-chart-foot">
              <span>
                Đầu vào: <b>{content.chart_in}</b>
              </span>
              <span>
                Đầu ra: <b className="up">{content.chart_out}</b>
              </span>
            </div>
          </RevealItem>

          <RevealItem className="proof-card">
            <div className="proof-card-head">
              <div>
                <h3>{content.sample_title}</h3>
                <p>{content.sample_sub}</p>
              </div>
              <span className="proof-badge proof-badge-coral">{content.sample_badge}</span>
            </div>

            <div className="proof-sample">
              <p className="proof-sample-label">{content.sample_label}</p>
              <p className="proof-sample-text">
                &quot;{content.sample_prefix}
                <del>{content.sample_del_1}</del>{" "}
                <ins>{content.sample_ins_1}</ins>
                {content.sample_mid}
                <del>{content.sample_del_2}</del>{" "}
                <ins>{content.sample_ins_2}</ins>
                {content.sample_suffix}&quot;
              </p>
              <p className="proof-sample-note">{content.sample_note}</p>
            </div>

            <div className="proof-criteria">
              {content.criteria.map((item) => (
                <div key={item.code} className="proof-criterion">
                  <span>{item.code}</span>
                  <b className={item.highlight ? "up" : undefined}>{item.score}</b>
                </div>
              ))}
            </div>
          </RevealItem>
        </StaggerChildren>

        <FadeUp delay={0.16}>
          <div className="proof-stats">
            {content.stats.map((stat) => (
              <div key={stat.value}>
                <b style={stat.color ? { color: `var(--${stat.color})` } : undefined}>{stat.value}</b>
                <span>{stat.label}</span>
              </div>
            ))}
          </div>
        </FadeUp>
      </div>
    </section>
  )
}
