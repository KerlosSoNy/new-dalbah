import Footer from '@/components/common/footer/footer'
import MainNavbar from '@/components/common/mainNavbar/MainNavbar'
import React from 'react'

export default function MainLayout({ children }: { children: React.ReactNode }) {
    return (
        <div className='w-full max-w-screen flex flex-col overflow-x-hidden min-h-screen h-full bg-white '>
            <MainNavbar />
            {/* <Navbar className={className} /> */}
            {children}
            <Footer />
        </div>
    )
}
