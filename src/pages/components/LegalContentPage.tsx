"use client"

import { Box, Container, Divider, Typography } from "@mui/material"
import { useContentSection } from "@/content"
import type { LandingContent } from "@/content/types"
import BannerTop from "../../assets/banner-top.png"
import BannerBottom from "../../assets/banner-bottom.png"

export default function LegalContentPage({ section }: { section: "terms" | "privacy" }) {
  const content = useContentSection(section) as LandingContent[typeof section]

  return (
    <Box
      sx={{
        backgroundImage: "linear-gradient(270deg, #002D39 0%, #176969 100.62%)",
        color: "white",
        position: "relative",
        overflow: "hidden",
        px: { xs: 2, sm: 3, md: 6 },
        py: { xs: 4, sm: 5, md: 8 },
      }}
    >
      <Container maxWidth="lg" sx={{ position: "relative", zIndex: 1 }}>
        <Box sx={{ position: "absolute", inset: 0, opacity: 0.2, pointerEvents: "none" }}>
          <Box component="img" src={BannerTop} alt="" sx={{ position: "absolute", top: 0, left: 0, width: "100%", height: "auto" }} />
          <Box component="img" src={BannerBottom} alt="" sx={{ position: "absolute", bottom: 0, left: 0, width: "100%", height: "auto" }} />
        </Box>

        <Box sx={{ maxWidth: "900px", margin: "0 auto", position: "relative", zIndex: 1 }}>
          <Typography
            variant="h3"
            component="h1"
            sx={{ mb: 2, fontSize: { xs: "28px", sm: "32px", md: "36px" }, fontWeight: 700, textAlign: "center" }}
          >
            {content.title}
          </Typography>
          <Typography sx={{ mb: 4, fontSize: { xs: "14px", md: "16px" }, textAlign: "center", opacity: 0.8 }}>
            <strong>{content.updated_prefix}</strong> {content.updated_date}
          </Typography>
          <Typography sx={{ mb: 4, fontSize: { xs: "14px", md: "16px" }, lineHeight: 1.8 }}>
            {content.intro}
          </Typography>
          <Divider sx={{ my: 4, borderColor: "rgba(255,255,255,0.2)" }} />
          <Box
            dangerouslySetInnerHTML={{ __html: content.body_html }}
            sx={{
              color: "white",
              "& h2, & h3": { color: "white", mt: 4, mb: 2, fontWeight: 600 },
              "& h2": { fontSize: { xs: "20px", md: "24px" } },
              "& h3": { fontSize: { xs: "18px", md: "21px" } },
              "& p, & li, & strong": { color: "white" },
              "& p, & li": { fontSize: { xs: "14px", md: "16px" }, lineHeight: 1.8 },
              "& p": { mb: 2 },
              "& ul": { mb: 4, pl: 3 },
            }}
          />
        </Box>
      </Container>
    </Box>
  )
}
