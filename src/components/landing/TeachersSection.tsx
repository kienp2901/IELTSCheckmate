"use client"

import { Box, Container, Typography, Card, Link, IconButton, useTheme, useMediaQuery } from "@mui/material"
import { motion, AnimatePresence } from "framer-motion"
import { useEffect, useMemo, useState } from "react"
import { useSwipeable } from "react-swipeable"
import { ChevronLeft, ChevronRight } from "@mui/icons-material"
import LinkedInIcon from "@mui/icons-material/LinkedIn"
import { useContentSection } from "@/content"
import { FadeUp } from "./motion"
import MsLienImage from "../../assets/Ms-Lien.jpg"
import MrBachImage from "../../assets/Mr-Bach.jpg"
import MrDuyAnhImage from "../../assets/Mr-DuyAnh1.jpg"

const TEACHER_IMAGE_MAP: Record<string, string> = {
  "Cô Phạm Ngọc Liên": MsLienImage,
  "Thầy Phan Tất Bách": MrBachImage,
  "Thầy Nguyễn Duy Anh": MrDuyAnhImage,
}

type CouncilMember = {
  name: string
  role?: string
  score?: string
  image: string
  profileLink?: string
  sections: {
    title: string
    items: string[]
  }[]
}

const fallbackCouncilMembers: CouncilMember[] = [
  {
    name: "Cô Phạm Ngọc Liên",
    role: "Cố vấn Học thuật",
    score: "IELTS 8.5",
    image: TEACHER_IMAGE_MAP["Cô Phạm Ngọc Liên"],
    sections: [
      {
        title: "🎓 Học thuật",
        items: [
          "Thủ khoa đầu vào ngành Ngôn ngữ Anh – ULIS; tốt nghiệp loại Giỏi",
          "Thạc sĩ Ngôn ngữ Anh – Trường Đại học Ngoại ngữ, ĐHQGHN",
        ],
      },
      {
        title: "💼 Kinh nghiệm & Vai trò",
        items: [
          "Cựu giảng viên Khoa Tiếng Anh – Đại học Mở Hà Nội",
          "Phiên dịch viên cho các hội thảo của Chính phủ, NGOs và tập đoàn quốc tế (Google, FPT, …)",
          "10 năm kinh nghiệm giảng dạy IELTS",
        ],
      },
    ],
  },
  {
    name: "Thầy Phan Tất Bách",
    role: "Cố vấn Học thuật & Nghiên cứu Ngôn ngữ",
    score: "IELTS 8.5",
    image: TEACHER_IMAGE_MAP["Thầy Phan Tất Bách"],
    sections: [
      {
        title: "🎓 Học thuật & Nghiên cứu",
        items: [
          "Nghiên cứu sinh Tiến sĩ Ngôn ngữ học Tính toán – ĐH Leuven (Học bổng Marie Skłodowska-Curie của EU)",
          "Thủ khoa đầu ra Thạc sĩ Ngôn ngữ học – Đại học Stirling",
        ],
      },
      {
        title: "💼 Kinh nghiệm & Vai trò",
        items: [
          "7 năm kinh nghiệm giảng dạy & xây dựng khung đánh giá IELTS",
          "Chứng chỉ IELTS 8.5 Overall",
        ],
      },
    ],
  },
  {
    name: "Thầy Nguyễn Duy Anh",
    role: "Giám đốc Học thuật IELTS Checkmate",
    score: "IELTS 8.0",
    image: TEACHER_IMAGE_MAP["Thầy Nguyễn Duy Anh"],
    sections: [
      {
        title: "🎓 Học thuật",
        items: [
          "Cử nhân Học viện Báo chí & Tuyên truyền – Khoa Quan hệ Quốc tế",
          "Chứng chỉ giảng dạy quốc tế TESOL · IELTS 8.0",
        ],
      },
      {
        title: "💼 Kinh nghiệm & Vai trò",
        items: [
          "5 năm Quản lý Chất lượng học tập & Sản phẩm – Galaxy Education",
          "4 năm giảng dạy IELTS tại các trung tâm lớn, hỗ trợ 100+ học viên đạt 6.5+",
        ],
      },
    ],
  },
]

export default function TeachersSection() {
  const content = useContentSection("teachers")
  const councilMembers = useMemo<CouncilMember[]>(
    () => content.items.length
      ? content.items.map((member) => ({
          ...member,
          image: member.image_url || TEACHER_IMAGE_MAP[member.name] || member.image || "",
        }))
      : fallbackCouncilMembers,
    [content.items]
  )
  const theme = useTheme()
  const isMdUp = useMediaQuery(theme.breakpoints.up("md"))
  const itemsPerPage = isMdUp ? 2 : 1
  const slideCount =
    isMdUp && councilMembers.length > itemsPerPage
      ? councilMembers.length - itemsPerPage + 1
      : Math.ceil(councilMembers.length / itemsPerPage)
  const [activeSlide, setActiveSlide] = useState(0)
  const [direction, setDirection] = useState(0)
  const [isPaused, setIsPaused] = useState(false)

  const handlers = useSwipeable({
    onSwipedLeft: () => handleSlideChange((activeSlide + 1) % slideCount),
    onSwipedRight: () => handleSlideChange((activeSlide - 1 + slideCount) % slideCount),
  })

  useEffect(() => {
    if (isPaused) return
    const timer = setInterval(() => {
      setDirection(1)
      setActiveSlide((prev) => (prev + 1) % slideCount)
    }, 3500)
    return () => clearInterval(timer)
  }, [slideCount, isPaused])

  const handleSlideChange = (index: number) => {
    setDirection(index > activeSlide ? 1 : -1)
    setActiveSlide(index)
  }

  const visibleMembers = useMemo(() => {
    const start =
      isMdUp && councilMembers.length > itemsPerPage ? activeSlide : activeSlide * itemsPerPage
    return councilMembers.slice(start, start + itemsPerPage)
  }, [activeSlide, councilMembers, itemsPerPage, isMdUp])

  const slideVariants = {
    enter: (dir: number) => ({ x: dir > 0 ? 100 : -100, opacity: 0 }),
    center: { x: 0, opacity: 1, transition: { duration: 0.35 } },
    exit: (dir: number) => ({ x: dir < 0 ? 100 : -100, opacity: 0, transition: { duration: 0.25 } }),
  }

  return (
    <section className="section section-mint" id="teachers">
      <div className="container">
        <FadeUp>
          <div className="section-head">
            <div className="kicker">{content.kicker}</div>
            <h2>{content.title}</h2>
            <p>{content.description}</p>
          </div>
        </FadeUp>
      </div>

      {/* Slide area uses wider MUI Container to match original AcademicCouncil */}
      <Container maxWidth="xl">
        <Box
          {...handlers}
          onMouseEnter={() => setIsPaused(true)}
          onMouseLeave={() => setIsPaused(false)}
          sx={{ position: "relative" }}
        >
          <AnimatePresence initial={false} custom={direction} mode="wait">
            <Box
              key={activeSlide}
              component={motion.div}
              custom={direction}
              variants={slideVariants}
              initial="enter"
              animate="center"
              exit="exit"
              sx={{
                display: "grid",
                gridTemplateColumns: { xs: "1fr", md: "repeat(2, 1fr)" },
                gap: { xs: 3, md: 4 },
                alignItems: "stretch",
              }}
            >
              {visibleMembers.map((member, index) => (
                <Card
                  key={member.name + index}
                  component={motion.div}
                  whileHover={{ scale: 1.01, transition: { duration: 0.15 } }}
                  sx={{
                    height: { xs: "auto", md: "500px" },
                    minHeight: { xs: "auto", md: "500px" },
                    display: "flex",
                    flexDirection: { xs: "column", md: "row" },
                    bgcolor: "#FFFFFF",
                    borderRadius: "12px",
                    boxShadow: "0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06)",
                    border: "1px solid #E5E7EB",
                    overflow: "hidden",
                  }}
                >
                  <Box
                    sx={{
                      position: "relative",
                      flex: { xs: "0 0 auto", md: "0 0 45%" },
                      height: { xs: "360px", md: "100%" },
                      minHeight: { md: 360 },
                      overflow: "hidden",
                      order: { xs: 0, md: 0 },
                    }}
                  >
                    <Box
                      component="img"
                      src={member.image}
                      alt={member.name}
                      sx={{
                        width: "100%",
                        height: "100%",
                        objectFit: "cover",
                        objectPosition: { xs: "center center", md: "center 15%" },
                        display: "block",
                        filter: "brightness(0.95)",
                      }}
                    />
                    <Box
                      sx={{
                        position: "absolute",
                        top: 0,
                        bottom: 0,
                        left: 0,
                        right: 0,
                        background: {
                          xs: "linear-gradient(to top, rgba(0,0,0,0.15) 0%, transparent 100%)",
                          md: "linear-gradient(to left, rgba(0,0,0,0.1) 0%, transparent 20%)",
                        },
                      }}
                    />
                    {member.score ? (
                      <Box
                        sx={{
                          position: "absolute",
                          top: 16,
                          left: 16,
                          px: 1.5,
                          py: 0.75,
                          borderRadius: "999px",
                          bgcolor: "#053f32",
                          color: "#fff",
                          fontSize: 12,
                          fontWeight: 800,
                          lineHeight: 1,
                        }}
                      >
                        {member.score}
                      </Box>
                    ) : null}
                  </Box>

                  <Box
                    sx={{
                      flex: { xs: "1", md: "0 0 55%" },
                      p: { xs: 2, md: 3 },
                      display: "flex",
                      flexDirection: "column",
                      gap: 1,
                      justifyContent: "flex-start",
                    }}
                  >
                    <Box sx={{ mb: 1 }}>
                      <Typography
                        variant="h5"
                        sx={{
                          fontWeight: 700,
                          fontSize: { xs: "20px", md: "22px" },
                          color: "#111827",
                          lineHeight: 1.3,
                        }}
                      >
                        {member.name}
                      </Typography>
                      {member.role ? (
                        <Typography
                          sx={{
                            mt: 0.5,
                            fontSize: { xs: "12px", md: "13px" },
                            fontWeight: 700,
                            color: "#046b53",
                          }}
                        >
                          {member.role}
                        </Typography>
                      ) : null}
                    </Box>

                    <Box sx={{ display: "flex", flexDirection: "column", gap: 1.25 }}>
                      {member.sections?.map((section, sectionIdx) => (
                        <Box
                          key={sectionIdx}
                          sx={{
                            display: "flex",
                            flexDirection: "column",
                            gap: 0.75,
                            ...(sectionIdx > 0
                              ? {
                                  pt: 1.25,
                                  borderTop: "1px solid #E5E7EB",
                                }
                              : null),
                          }}
                        >
                          <Typography
                            sx={{
                              fontWeight: 700,
                              color: "#0F172A",
                              fontSize: { xs: "14px", md: "15px" },
                              letterSpacing: 0.2,
                            }}
                          >
                            {section.title}
                          </Typography>
                          <Box
                            component="ul"
                            sx={{
                              m: 0,
                              pl: 2.5,
                              display: "flex",
                              flexDirection: "column",
                              gap: 0.75,
                              color: "#4B5563",
                              fontSize: { xs: "13px", md: "14px" },
                              lineHeight: 1.7,
                            }}
                          >
                            {section.items.map((item, itemIdx) => (
                              <Box component="li" key={itemIdx}>
                                {item}
                              </Box>
                            ))}
                          </Box>
                        </Box>
                      ))}

                      {member.profileLink ? (
                        <Box sx={{ display: "flex", alignItems: "center", gap: 1, mt: 0.5 }}>
                          <LinkedInIcon sx={{ fontSize: { xs: "18px", md: "20px" }, color: "#0077B5" }} />
                          <Link
                            href={member.profileLink}
                            target="_blank"
                            rel="noopener noreferrer"
                            underline="hover"
                            sx={{
                              fontSize: { xs: "13px", md: "14px" },
                              color: "#2563EB",
                              fontWeight: 600,
                              display: "flex",
                              alignItems: "center",
                            }}
                          >
                            LinkedIn Profile
                          </Link>
                        </Box>
                      ) : null}
                    </Box>
                  </Box>
                </Card>
              ))}
            </Box>
          </AnimatePresence>

          <Box
            sx={{
              display: "flex",
              justifyContent: "center",
              alignItems: "center",
              gap: 1.5,
              mt: { xs: 3, md: 4 },
            }}
          >
            <IconButton
              onClick={() => handleSlideChange((activeSlide - 1 + slideCount) % slideCount)}
              disabled={activeSlide === 0}
              sx={{
                width: 40,
                height: 40,
                bgcolor: "#E5E7EB",
                color: "#6B7280",
                "&:hover": { bgcolor: "#D1D5DB" },
                "&:disabled": { bgcolor: "#F3F4F6", color: "#D1D5DB" },
              }}
            >
              <ChevronLeft />
            </IconButton>

            <Box sx={{ display: "flex", gap: 1 }}>
              {Array.from({ length: slideCount }).map((_, idx) => (
                <Box
                  key={idx}
                  onClick={() => handleSlideChange(idx)}
                  sx={{
                    width: idx === activeSlide ? 22 : 8,
                    height: 8,
                    borderRadius: idx === activeSlide ? 4 : "50%",
                    bgcolor: idx === activeSlide ? "#0E9F97" : "#D9D9D9",
                    cursor: "pointer",
                    transition: "all 0.2s ease",
                  }}
                />
              ))}
            </Box>

            <IconButton
              onClick={() => handleSlideChange((activeSlide + 1) % slideCount)}
              disabled={activeSlide === slideCount - 1}
              sx={{
                width: 40,
                height: 40,
                bgcolor: "#E5E7EB",
                color: "#6B7280",
                "&:hover": { bgcolor: "#D1D5DB" },
                "&:disabled": { bgcolor: "#F3F4F6", color: "#D1D5DB" },
              }}
            >
              <ChevronRight />
            </IconButton>
          </Box>
        </Box>
      </Container>
    </section>
  )
}
