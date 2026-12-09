import { useContentSection } from "@/content"
import SectionContainer from "./SectionContainer"
import { FadeUp, RevealItem, StaggerChildren } from "./motion"

export default function CheckmateSystemSection() {
  const content = useContentSection("system")
  const footerBoldIndex = content.footer.indexOf("CHECK +")

  return (
    <SectionContainer id="system">
      <div className="cmate">
        <div className="cmate-checker" />
        <FadeUp>
          <div className="cmate-head">
            <div className="kicker" style={{ color: "var(--sun)" }}>
              {content.kicker}
            </div>
            <h2>
              {content.title_line1}
              <br />
              {content.title_line2}
            </h2>
            <p>{content.description}</p>
          </div>
        </FadeUp>
        <StaggerChildren className="spell" stagger={0.1} delayChildren={0.12}>
          {content.steps.map((step) => (
            <RevealItem className="spell-sq" key={step.letter}>
              <div className="letter">{step.letter}</div>
              <b>{step.title}</b>
              <span>{step.body}</span>
            </RevealItem>
          ))}
        </StaggerChildren>
        <FadeUp delay={0.2}>
          <div className="spell-word">
            {footerBoldIndex >= 0 ? (
              <>
                {content.footer.slice(0, footerBoldIndex)}
                <b>{content.footer.slice(footerBoldIndex)}</b>
              </>
            ) : content.footer}
          </div>
        </FadeUp>
      </div>
    </SectionContainer>
  )
}
