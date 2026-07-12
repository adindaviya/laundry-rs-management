import { Menu } from 'lucide-react';

export default function MobileHeader({ onMenuClick }) {
    return (
        <header className="lg:hidden flex items-center justify-between bg-white border-b border-slate-100 px-6 py-4 sticky top-0 z-40 shadow-sm">
            <div className="flex items-center gap-3">
                <img src="/logo.png" alt="Inocare Logo" className="h-8 w-auto" />
                <div>
                    <h1 className="text-sm font-bold text-teal-800 leading-none">INOCARE</h1>
                    <span className="text-[10px] text-slate-400">Laundry Management</span>
                </div>
            </div>
            <button
                onClick={onMenuClick}
                className="text-slate-500 hover:text-teal-600 focus:outline-none"
            >
                <Menu className="w-6 h-6" />
            </button>
        </header>
    );
}
