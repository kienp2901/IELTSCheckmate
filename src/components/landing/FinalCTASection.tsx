import { useContentSection } from "@/content"
import { useDialog } from "@/contexts/DialogContext"
import { ScaleFade } from "./motion"

export default function FinalCTASection() {
  const content = useContentSection("final_cta")
  const { openPlacementTest } = useDialog()

  return (
    <section className="section" id="test">
      <div className="container">
        <ScaleFade>
          <div className="final-cta">
            <div className="checker-fade" />
            <div className="kicker">{content.kicker}</div>
            <h2>
              {content.title_line1}
              <br />
              {content.title_line2}
            </h2>
            <p>{content.description}</p>
            <div className="final-cta-pills">
              {content.pills.map((pill) => <span key={pill}>{pill}</span>)}
            </div>
            <button className="btn btn-primary" type="button" onClick={openPlacementTest}>
              {content.cta_label}
            </button>
          </div>
        </ScaleFade>
      </div>
    </section>
  )
}
