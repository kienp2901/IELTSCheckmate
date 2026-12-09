import { useState } from "react"
import { api } from "@/api/api"
import { FadeUp, RevealItem, StaggerChildren } from "./motion"

const CURRENT_BAND_OPTIONS = [
  { value: "Chưa rõ", label: "Chưa rõ / Mất gốc" },
  { value: "2.5 - 3.5", label: "Khoảng 2.5 – 3.5" },
  { value: "4.0 - 4.5", label: "Khoảng 4.0 – 4.5" },
  { value: "5.0 - 5.5", label: "Khoảng 5.0 – 5.5" },
  { value: "6.0+", label: "Từ 6.0 trở lên" },
]

const TARGET_OPTIONS = [
  { value: "Foundation / 2.5+", label: "Xây nền Foundation (2.5+)" },
  { value: "3.5", label: "IELTS 3.5" },
  { value: "4.5", label: "IELTS 4.5" },
  { value: "5.5", label: "IELTS 5.5" },
  { value: "6.5+", label: "IELTS 6.5+" },
  { value: "7.0+", label: "IELTS 7.0+" },
]

const PAIN_OPTIONS = [
  "Mất gốc / Nền yếu",
  "Kẹt Writing & Speaking",
  "Cần thi gấp 3–6 tháng",
  "Chưa biết band hiện tại",
  "Người đi làm ít thời gian",
]

const TAG_CURRENT = "Band hiện tại"
const TAG_TARGET = "Band mục tiêu"
const TAG_PAIN = "Khó khăn"

const STRUCTURED_TAGS = [TAG_CURRENT, TAG_TARGET, TAG_PAIN]

function upsertTaggedLine(note: string, tag: string, value: string) {
  const values: Record<string, string> = {}
  const freeLines: string[] = []

  for (const line of note.split("\n")) {
    const trimmed = line.trim()
    const matchedTag = STRUCTURED_TAGS.find((item) => trimmed.startsWith(`${item}:`))

    if (matchedTag) {
      values[matchedTag] = trimmed.slice(matchedTag.length + 1).trim()
      continue
    }

    freeLines.push(line)
  }

  if (value.trim()) {
    values[tag] = value.trim()
  } else {
    delete values[tag]
  }

  while (freeLines.length && !freeLines[0].trim()) {
    freeLines.shift()
  }
  while (freeLines.length && !freeLines[freeLines.length - 1].trim()) {
    freeLines.pop()
  }

  const structured = STRUCTURED_TAGS.filter((item) => values[item]).map(
    (item) => `${item}: ${values[item]}`
  )

  if (!freeLines.length) return structured.join("\n")
  if (!structured.length) return freeLines.join("\n")
  return `${structured.join("\n")}\n${freeLines.join("\n")}`
}

function buildInitialNote(currentBand: string, target: string, pains: string[] = []) {
  let note = ""
  note = upsertTaggedLine(note, TAG_CURRENT, currentBand)
  note = upsertTaggedLine(note, TAG_TARGET, target)
  if (pains.length) {
    note = upsertTaggedLine(note, TAG_PAIN, pains.join(", "))
  }
  return note
}

export default function ContactSection() {
  const [formData, setFormData] = useState({
    name: "",
    phone: "",
    currentBand: "Chưa rõ",
    target: "6.5+",
    note: buildInitialNote("Chưa rõ", "6.5+"),
  })
  const [selectedPains, setSelectedPains] = useState<string[]>([])
  const [isSubmitting, setIsSubmitting] = useState(false)
  const [submitted, setSubmitted] = useState(false)

  const handleSubmit = async (event: React.FormEvent<HTMLFormElement>) => {
    event.preventDefault()

    setIsSubmitting(true)
    try {
      await api.contact.create({
        name: formData.name,
        phone: formData.phone,
        currentBand: formData.currentBand,
        target: formData.target,
        message: formData.note.trim(),
      })

      setSubmitted(true)
      setSelectedPains([])
      setFormData({
        name: "",
        phone: "",
        currentBand: "Chưa rõ",
        target: "6.5+",
        note: buildInitialNote("Chưa rõ", "6.5+"),
      })

      setTimeout(() => {
        setSubmitted(false)
      }, 1800)
    } catch (error: any) {
      alert(error?.message || "Có lỗi xảy ra khi gửi thông tin. Vui lòng thử lại!")
    } finally {
      setIsSubmitting(false)
    }
  }

  const handleChange = (event: React.ChangeEvent<HTMLInputElement | HTMLTextAreaElement | HTMLSelectElement>) => {
    const { name, value } = event.target

    if (name === "currentBand") {
      setFormData((prev) => ({
        ...prev,
        currentBand: value,
        note: upsertTaggedLine(prev.note, TAG_CURRENT, value),
      }))
      return
    }

    if (name === "target") {
      setFormData((prev) => ({
        ...prev,
        target: value,
        note: upsertTaggedLine(prev.note, TAG_TARGET, value),
      }))
      return
    }

    setFormData((prev) => ({ ...prev, [name]: value }))
  }

  const togglePain = (pain: string) => {
    const nextPains = selectedPains.includes(pain)
      ? selectedPains.filter((item) => item !== pain)
      : [...selectedPains, pain]

    setSelectedPains(nextPains)
    setFormData((prev) => ({
      ...prev,
      note: upsertTaggedLine(prev.note, TAG_PAIN, nextPains.join(", ")),
    }))
  }

  const idlePulse = !isSubmitting && !submitted

  return (
    <section id="tu-van" className="section section-mint" style={{ paddingTop: 20 }}>
      <div className="container">
        <FadeUp>
          <div className="section-head">
            <div className="kicker">Tư vấn lộ trình</div>
            <h2>Bắt đầu bằng một cuộc trò chuyện đúng vấn đề.</h2>
            <p>
              Để lại thông tin. Đội ngũ học thuật Checkmate sẽ tư vấn band hiện tại, mục tiêu và lớp phù hợp nhất cho
              bạn.
            </p>
          </div>
        </FadeUp>
        <FadeUp delay={0.08}>
          <form className="contact-form" onSubmit={handleSubmit}>
            <StaggerChildren className="grid2" stagger={0.06} delayChildren={0.04}>
              <RevealItem>
                <label className="contact-label" htmlFor="consult-name">
                  Họ và tên <span>*</span>
                </label>
                <input
                  id="consult-name"
                  name="name"
                  value={formData.name}
                  onChange={handleChange}
                  required
                  placeholder="Nguyễn Văn A"
                />
              </RevealItem>
              <RevealItem>
                <label className="contact-label" htmlFor="consult-phone">
                  Số điện thoại / Zalo <span>*</span>
                </label>
                <input
                  id="consult-phone"
                  name="phone"
                  value={formData.phone}
                  onChange={handleChange}
                  required
                  placeholder="09xx xxx xxx"
                />
              </RevealItem>
              <RevealItem>
                <label className="contact-label" htmlFor="consult-current-band">
                  Band hiện tại
                </label>
                <select
                  id="consult-current-band"
                  name="currentBand"
                  value={formData.currentBand}
                  onChange={handleChange}
                  required
                >
                  {CURRENT_BAND_OPTIONS.map((option) => (
                    <option key={option.value} value={option.value}>
                      {option.label}
                    </option>
                  ))}
                </select>
              </RevealItem>
              <RevealItem>
                <label className="contact-label" htmlFor="consult-target">
                  Band mục tiêu
                </label>
                <select
                  id="consult-target"
                  name="target"
                  value={formData.target}
                  onChange={handleChange}
                  required
                >
                  {TARGET_OPTIONS.map((option) => (
                    <option key={option.value} value={option.value}>
                      {option.label}
                    </option>
                  ))}
                </select>
              </RevealItem>
            </StaggerChildren>

            <FadeUp delay={0.16}>
              <div className="contact-pains">
                <label className="contact-label">Khó khăn lớn nhất của bạn hiện tại (chọn nhanh):</label>
                <div className="contact-chips">
                  {PAIN_OPTIONS.map((pain) => {
                    const active = selectedPains.includes(pain)
                    return (
                      <button
                        key={pain}
                        type="button"
                        className={`contact-chip${active ? " is-active" : ""}`}
                        onClick={() => togglePain(pain)}
                      >
                        {pain}
                      </button>
                    )
                  })}
                </div>
              </div>

              <label className="contact-label" htmlFor="consult-note">
                Ghi chú thêm (tùy chọn)
              </label>
              <textarea
                id="consult-note"
                name="note"
                value={formData.note}
                onChange={handleChange}
                placeholder="VD: Muốn học tối thứ 3,5 hoặc quan tâm lớp khai giảng tháng 12..."
                rows={4}
              />

              <button
                className={`btn btn-primary${idlePulse ? " btn-idle-pulse" : ""}`}
                type="submit"
                disabled={isSubmitting || submitted}
                style={isSubmitting || submitted ? { opacity: 0.75 } : undefined}
              >
                {isSubmitting
                  ? "Đang gửi..."
                  : submitted
                    ? "Đã nhận thông tin ✓"
                    : "Nhận tư vấn lộ trình 1-1 →"}
              </button>

              <p className="contact-trust">Tư vấn 1-1 miễn phí · Phản hồi trong 2 giờ · Cam kết không spam</p>
            </FadeUp>
          </form>
        </FadeUp>
      </div>
    </section>
  )
}
