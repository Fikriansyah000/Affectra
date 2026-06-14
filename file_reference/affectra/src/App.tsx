import { motion } from "motion/react";
import { Mail, Lock, Bot, Github, Apple, LayoutGrid } from "lucide-react";
import { useState } from "react";

const Blob = ({ color, size, top, left, delay, duration }: { 
  color: string, 
  size: string, 
  top: string, 
  left: string, 
  delay: number,
  duration: number 
}) => (
  <motion.div
    className={`absolute rounded-full blur-[80px] opacity-40 ${color}`}
    style={{ width: size, height: size, top, left }}
    animate={{
      x: [0, 50, -30, 0],
      y: [0, -80, 40, 0],
      scale: [1, 1.1, 0.9, 1],
    }}
    transition={{
      duration: duration,
      repeat: Infinity,
      delay: delay,
      ease: "easeInOut",
    }}
  />
);

export default function App() {
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");

  return (
    <div className="relative min-h-screen w-full flex items-center justify-center overflow-hidden bg-[#0a0a0f]">
      {/* Background Blobs */}
      <div className="fixed inset-0 z-0 overflow-hidden pointer-events-none">
        <Blob color="bg-blue-600" size="400px" top="-10%" left="5%" delay={0} duration={25} />
        <Blob color="bg-purple-600" size="500px" top="20%" left="60%" delay={2} duration={30} />
        <Blob color="bg-indigo-600" size="450px" top="60%" left="-5%" delay={1} duration={28} />
        <Blob color="bg-blue-500" size="300px" top="84%" left="72%" delay={0} duration={22} />
      </div>

      {/* Login Card */}
      <motion.div 
        initial={{ opacity: 0, y: 20 }}
        animate={{ opacity: 1, y: 0 }}
        transition={{ duration: 0.8, ease: "easeOut" }}
        className="z-10 w-full max-w-md mx-4 p-8 glass rounded-[2.5rem] flex flex-col items-center gap-6"
      >
        {/* Logo and Header */}
        <div className="flex flex-col items-center gap-4">
          <div className="w-14 h-14 bg-indigo-600 rounded-2xl flex items-center justify-center shadow-[0_0_20px_rgba(79,70,229,0.5)]">
            <Bot className="w-8 h-8 text-white" />
          </div>
          <div className="text-center">
            <h1 className="text-3xl font-bold tracking-tight mb-2">Affectra</h1>
            <p className="text-white/60 text-sm leading-relaxed max-w-[280px]">
              Selamat datang kembali! Mari lanjutkan perjalanan belajarmu bersama mentor cerdas.
            </p>
          </div>
        </div>

        {/* Form */}
        <div className="w-full space-y-5">
          <div className="space-y-2">
            <label className="text-[10px] font-bold text-white/50 tracking-widest uppercase ml-1">
              Alamat Email
            </label>
            <div className="relative group">
              <div className="absolute inset-y-0 left-4 flex items-center pointer-events-none text-white/40 group-focus-within:text-white/70 transition-colors">
                <Mail size={18} />
              </div>
              <input
                type="email"
                placeholder="nama@email.com"
                className="w-full glass-input pl-12 h-14"
                value={email}
                onChange={(e) => setEmail(e.target.value)}
              />
            </div>
          </div>

          <div className="space-y-2">
            <div className="flex justify-between items-center px-1">
              <label className="text-[10px] font-bold text-white/50 tracking-widest uppercase">
                Kata Sandi
              </label>
              <button className="text-[11px] text-white/40 hover:text-white/70 transition-colors">
                Lupa sandi?
              </button>
            </div>
            <div className="relative group">
              <div className="absolute inset-y-0 left-4 flex items-center pointer-events-none text-white/40 group-focus-within:text-white/70 transition-colors">
                <Lock size={18} />
              </div>
              <input
                type="password"
                placeholder="••••••••"
                className="w-full glass-input pl-12 h-14"
                value={password}
                onChange={(e) => setPassword(e.target.value)}
              />
            </div>
          </div>

          <button className="w-full h-14 rounded-2xl bg-indigo-600 text-white font-bold tracking-widest uppercase hover:bg-indigo-500 transition-all shadow-[0_0_30px_rgba(79,70,229,0.3)] active:scale-[0.98] mt-2">
            Masuk
          </button>
        </div>

        {/* Divider */}
        <div className="w-full flex items-center gap-4 py-2">
          <div className="h-[1px] flex-1 bg-white/10"></div>
          <span className="text-[10px] font-bold text-white/30 tracking-widest uppercase">Atau Masuk Dengan</span>
          <div className="h-[1px] flex-1 bg-white/10"></div>
        </div>

        {/* Social Buttons */}
        <div className="flex gap-4">
          <button className="w-12 h-12 glass rounded-xl flex items-center justify-center hover:bg-white/10 transition-colors group">
            <LayoutGrid size={20} className="text-white/60 group-hover:text-white transition-colors" />
          </button>
          <button className="w-12 h-12 glass rounded-xl flex items-center justify-center hover:bg-white/10 transition-colors group">
            <Apple size={20} className="text-white/60 group-hover:text-white transition-colors" />
          </button>
        </div>

        {/* Footer */}
        <p className="text-sm text-white/50">
          Belum punya akun? <button className="text-white hover:underline transition-all">Daftar di sini</button>
        </p>
      </motion.div>

      {/* Site Footer */}
      <div className="fixed bottom-8 w-full flex justify-center gap-8 text-[10px] font-bold text-white/30 tracking-widest uppercase">
        <button className="hover:text-white/60 transition-colors">Syarat & Ketentuan</button>
        <button className="hover:text-white/60 transition-colors">Kebijakan Privasi</button>
        <button className="hover:text-white/60 transition-colors">Bantuan</button>
      </div>
    </div>
  );
}
