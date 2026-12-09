import { useContentSection } from "@/content"
import SectionContainer from "./SectionContainer"
import SectionHead from "./SectionHead"
import { FadeUp, RevealItem, StaggerChildren } from "./motion"

export default function PositioningSection() {
  const content = useContentSection("positioning")

  return (
    <SectionContainer mint>
      <FadeUp>
        <SectionHead
          kicker={content.kicker}
          title={
            <>
              {content.title_line1}
              <br />
              {content.title_line2}
            </>
          }
          description={content.description}
        />
      </FadeUp>

      <StaggerChildren className="position-grid" stagger={0.1}>
        {content.cards.map((card) => (
          <RevealItem className="position-card" key={card.title}>
            <div className={`position-badge ${card.tone}`}>{card.badge}</div>
            <h3>{card.title}</h3>
            <strong>{card.strong}</strong>
            <p>{card.body}</p>
          </RevealItem>
        ))}
      </StaggerChildren>
    </SectionContainer>
  )
}
