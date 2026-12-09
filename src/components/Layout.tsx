"use client"

import { useEffect, useState } from "react"
import { Box, CssBaseline } from "@mui/material"
import { Outlet } from "react-router"

import Header from "./Header"
import Footer from "./Footer"
import ChatButtons from "./ChatButtons"
import { CustomBreadcrumbProvider } from "@/contexts/CustomBreadcrumb"
import HeroBanner from "@/components/landing/HeroBanner"

const isCourseDetailHash = () => /^#course\//.test(window.location.hash)

const Layout = () => {
  const [showHero, setShowHero] = useState(() =>
    typeof window === "undefined" ? true : !isCourseDetailHash()
  )

  useEffect(() => {
    const sync = () => setShowHero(!isCourseDetailHash())
    sync()
    window.addEventListener("hashchange", sync)
    return () => window.removeEventListener("hashchange", sync)
  }, [])

  return (
    <>
      <CustomBreadcrumbProvider>
        <Box
          className="landing-page"
          sx={{
            backgroundColor: "#fff",
            display: "flex",
            flexDirection: "column",
          }}
        >
          <CssBaseline />
          <Header />

          <Box display="flex" minHeight="100vh" flexDirection="column">
            {showHero ? <HeroBanner /> : null}
            <Box
              component="main"
              sx={{ flex: 1, overflow: showHero ? "hidden" : "visible" }}
            >
              <Outlet />
            </Box>
          </Box>

          <Footer />
          <ChatButtons />
        </Box>
      </CustomBreadcrumbProvider>
    </>
  )
}

export default Layout

