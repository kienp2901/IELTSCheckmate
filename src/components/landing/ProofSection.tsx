import { FadeUp, RevealItem, StaggerChildren } from "./motion"

const PROOF_STEPS = [
  { title: "Before", desc: "Band / skill ban đầu", tone: "jade" },
  { title: "Week 1–5", desc: "Dữ liệu luyện tập", tone: "jade" },
  { title: "Feedback", desc: "Lỗi được xác định", tone: "jade" },
  { title: "Adjust", desc: "Giảng viên điều chỉnh", tone: "jade" },
  { title: "After", desc: "Kết quả thi thật", tone: "coral" },
] as const

const CHART_BARS = [
  { label: "Tuần 1", score: "4.5", height: "40%", tone: "muted" },
  { label: "Tuần 6", score: "5.5", height: "62%", tone: "jade" },
  { label: "Tuần 12 (Thi thật)", score: "6.5", height: "86%", tone: "dark" },
] as const

const CRITERIA = [
  { code: "TR", score: "6.5", highlight: false },
  { code: "CC", score: "6.5", highlight: false },
  { code: "LR", score: "7.0", highlight: true },
  { code: "GRA", score: "6.0", highlight: false },
] as const

export default function ProofSection() {
  return (
    <section className="section section-mint">
      <div className="container">
        <FadeUp>
          <div className="section-head">
            <div className="kicker">Proof</div>
            <h2>Tiến bộ phải có biên lai.</h2>
            <p>
              Không chỉ kể cảm nhận. Mọi bước tiến đều được theo dõi bằng bài tập, biểu đồ kỹ năng, kiểm tra định kỳ và
              kết quả thi thật.
            </p>
          </div>
        </FadeUp>

        <FadeUp delay={0.06}>
          <div className="proof">
            {PROOF_STEPS.map((step) => (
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
                <h3>Biểu đồ tiến bộ thực tế</h3>
                <p>Học viên Nguyễn Hoàng Phúc · Lộ trình 12 tuần</p>
              </div>
              <span className="proof-badge proof-badge-jade">✓ Kết quả thi thật đã xác thực</span>
            </div>

            <div className="proof-chart" aria-hidden>
              {CHART_BARS.map((bar) => (
                <div key={bar.label} className="proof-bar">
                  <strong className={`tone-${bar.tone}`}>{bar.score}</strong>
                  <i className={`tone-${bar.tone}`} style={{ height: bar.height }} />
                  <span>{bar.label}</span>
                </div>
              ))}
            </div>

            <div className="proof-chart-foot">
              <span>
                Đầu vào: <b>4.5 Overall</b>
              </span>
              <span>
                Đầu ra: <b className="up">6.5 Overall (+2.0 Band)</b>
              </span>
            </div>
          </RevealItem>

          <RevealItem className="proof-card">
            <div className="proof-card-head">
              <div>
                <h3>Biên lai chấm chữa AI + Giảng viên</h3>
                <p>Mẫu sửa bài Writing Task 2 trực tiếp trên hệ thống</p>
              </div>
              <span className="proof-badge proof-badge-coral">Writing Task 2</span>
            </div>

            <div className="proof-sample">
              <p className="proof-sample-label">Câu gốc & Gợi ý nâng cấp:</p>
              <p className="proof-sample-text">
                "Many people think that{" "}
                <del>technology make life easy</del>{" "}
                <ins>technological advancements streamline daily routines</ins>, but it also{" "}
                <del>gives bad effects</del> <ins>poses significant drawbacks</ins> to face-to-face communication."
              </p>
              <p className="proof-sample-note">
                Nhận xét giảng viên: Đã sửa lỗi chia động từ & nâng cấp collocation để đạt tiêu chí Lexical Resource band
                6.5+.
              </p>
            </div>

            <div className="proof-criteria">
              {CRITERIA.map((item) => (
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
            <div>
              <b style={{ color: "var(--coral)" }}>4 kỹ năng</b>
              <span>được theo dõi xuyên suốt từng tuần</span>
            </div>
            <div>
              <b>IELTS Checkmate</b>
              <span>vòng lặp học tập – dữ liệu – điều chỉnh</span>
            </div>
            <div>
              <b style={{ color: "var(--coral)" }}>1 → 1</b>
              <span>tư vấn lộ trình cá nhân hóa theo band</span>
            </div>
          </div>
        </FadeUp>
      </div>
    </section>
  )
}
