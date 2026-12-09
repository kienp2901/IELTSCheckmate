import { Fragment } from "react"
import { useContentSection } from "@/content"
import { ScaleFade } from "./motion"

function renderBold(text: string) {
  return text.split("**").map((part, index) =>
    index % 2 ? <strong key={index}>{part}</strong> : <Fragment key={index}>{part}</Fragment>
  )
}

export default function CommitmentSection() {
  const content = useContentSection("commitment")

  return (
    <section className="section">
      <div className="container">
        <ScaleFade>
          <div className="commitment">
            <div>
              <div className="kicker">{content.kicker}</div>
              <h2>{content.title}</h2>
              <p>{content.description}</p>
              <ul>
                {content.items.map((item) => <li key={item}>{renderBold(item)}</li>)}
              </ul>
            </div>
            <a className="btn btn-primary" href={content.cta_href}>
              {content.cta_label}
            </a>
          </div>
        </ScaleFade>
      </div>
    </section>
  )
}
