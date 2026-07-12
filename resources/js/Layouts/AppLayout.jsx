import { useState } from 'react';
import { usePage } from '@inertiajs/react';
import Sidebar from './Sidebar';
import TopNavbar from './TopNavbar';
import MobileHeader from './MobileHeader';
import FlashMessages from '../Components/FlashMessages';

export default function AppLayout({ children, title, subtitle }) {
    const [sidebarOpen, setSidebarOpen] = useState(false);

    return (
        <div className="text-slate-700 bg-slate-50/50 min-h-screen">
            {/* Mobile Header */}
            <MobileHeader onMenuClick={() => setSidebarOpen(true)} />

            <div className="flex min-h-screen">
                {/* Sidebar */}
                <Sidebar
                    isOpen={sidebarOpen}
                    onClose={() => setSidebarOpen(false)}
                />

                {/* Mobile Overlay */}
                {sidebarOpen && (
                    <div
                        className="fixed inset-0 bg-slate-900/40 z-40 lg:hidden transition-opacity"
                        onClick={() => setSidebarOpen(false)}
                    />
                )}

                {/* Main Content */}
                <main className="flex-1 flex flex-col min-w-0 overflow-y-auto max-h-screen">
                    {/* Top Navbar (Desktop) */}
                    <TopNavbar title={title} subtitle={subtitle} />

                    {/* Page Content */}
                    <div className="flex-1 p-6 lg:p-10">
                        <FlashMessages />
                        {children}
                    </div>

                    {/* Footer */}
                    <footer className="bg-white border-t border-slate-100 px-6 lg:px-10 py-4 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-400 gap-3 mt-auto">
                        <p>&copy; 2026 Digital Hospital Laundry</p>
                        <p>Version 2.0</p>
                    </footer>
                </main>
            </div>
        </div>
    );
}
