import { useDialog } from "@/contexts/DialogContext"
import { ScaleFade } from "./motion"

export default function FinalCTASection() {
  const { openDialog } = useDialog()

  return (
    <section className="section" id="test">
      <div className="container">
        <ScaleFade>
          <div className="final-cta">
            <div className="checker-fade" />
            <div className="kicker">Bắt đầu từ trình độ của bạn</div>
            <h2>
              Đừng đoán band của bạn.
              <br />
              Hãy đo nó.
            </h2>
            <p>
              Test đầu vào miễn phí để biết chính xác bạn đang ở đâu, điểm nghẽn nằm ở kỹ năng nào và chặng tiếp theo cần
              học gì.
            </p>
            <div className="final-cta-pills">
              <span>✓ 20 phút làm bài</span>
              <span>✓ Báo cáo điểm nghẽn 4 kỹ năng</span>
              <span>✓ Hoàn toàn miễn phí</span>
            </div>
            <button className="btn btn-primary" type="button" onClick={openDialog}>
              Làm bài test đầu vào miễn phí →
            </button>
          </div>
        </ScaleFade>
      </div>
    </section>
  )
}
