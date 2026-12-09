import { useContentSection } from "@/content"
import CheckmateButton from "./CheckmateButton"
import SectionContainer from "./SectionContainer"
import SectionHead from "./SectionHead"
import { FadeUp, RevealItem, StaggerChildren } from "./motion"

export default function PainSection() {
  const content = useContentSection("pain")

  return (
    <SectionContainer>
      <FadeUp>
        <SectionHead
          kicker={content.kicker}
          title={
            <>
              {content.title_line1}
              <br />
              <span className="mark-coral">{content.title_mark}</span>
            </>
          }
          description={content.description}
        />
      </FadeUp>

      <StaggerChildren className="pain-grid" stagger={0.1}>
        {content.cards.map((card) => (
          <RevealItem className="card" key={card.title}>
            <div className={`icon ${card.tone}`}>{card.icon}</div>
            <h3>{card.title}</h3>
            <p>{card.body}</p>
          </RevealItem>
        ))}
      </StaggerChildren>

      <FadeUp delay={0.15}>
        <div className="center-cta">
          <CheckmateButton variant="teal" href={content.cta_href}>
            {content.cta_label}
          </CheckmateButton>
        </div>
      </FadeUp>
    </SectionContainer>
  )
}
