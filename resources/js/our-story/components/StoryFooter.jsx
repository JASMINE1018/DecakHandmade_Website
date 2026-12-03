import Reveal from './Reveal';
import { InstagramIcon } from './icons';
import { FONTS } from '../theme';

const FOCUS_RING =
    'focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#B86B4B]';

export default function StoryFooter() {
    return (
        <footer className="bg-[#2A231E] px-8 pb-10 pt-16 text-[#D8D2CB] md:px-16">
            <Reveal className="mx-auto grid max-w-6xl grid-cols-1 gap-10 border-b border-[#3D342D] pb-14 md:grid-cols-12">
                {/* Brand */}
                <div className="md:col-span-4">
                    <h2
                        className="mb-3 text-xl text-white"
                        style={{ fontFamily: FONTS.display }}
                    >
                        Decak Handmade
                    </h2>
                    <p className="max-w-xs text-xs leading-relaxed text-[#A89F96]">
                        Handmade pieces with a personal touch for every special story.
                    </p>
                </div>

                {/* Visit Us */}
                <div className="md:col-span-5">
                    <h3 className="mb-4 text-xs font-semibold tracking-wider text-white">Visit Us</h3>
                    <div className="space-y-2.5 text-xs leading-relaxed text-[#A89F96]">
                        <p>
                            <a
                                href="https://maps.google.com/?q=Jl.+Bendul+Merisi+Airdas+No.64C,+Wonocolo,+Surabaya+60239"
                                target="_blank"
                                rel="noreferrer"
                                className={`transition-colors hover:text-white ${FOCUS_RING}`}
                            >
                                Jl. Bendul Merisi Airdas No.64C, Bendul Merisi,
                                <br />
                                Kec. Wonocolo, Surabaya, Jawa Timur 60239
                            </a>
                        </p>
                        <p className="text-[#8C837A]">
                            Tue–Fri: 10.00–18.00 WIB · Sat–Sun: 10.00–17.00 WIB
                        </p>
                    </div>
                </div>

                {/* Contact */}
                <div className="md:col-span-3">
                    <h3 className="mb-4 text-xs font-semibold tracking-wider text-white">Contact Us</h3>
                    <ul className="space-y-3 text-xs text-[#A89F96]">
                        <li>
                            <a
                                href="https://www.instagram.com/decak_handmades?utm_source=ig_web_button_share_sheet&avpt=ZDNlZDc0MzIxNw=="
                                target="_blank"
                                rel="noreferrer"
                                className={`inline-flex items-center gap-2 transition-colors hover:text-white ${FOCUS_RING}`}
                            >
                                <span className="flex h-5 w-5 items-center justify-center rounded-full bg-white text-[#2A231E]">
                                    <InstagramIcon className="h-3 w-3" />
                                </span>
                                <span>@decak.handmade</span>
                            </a>
                        </li>
                        <li>
                            <a
                                href="https://wa.me/6281249674867"
                                target="_blank"
                                rel="noreferrer"
                                className={`transition-colors hover:text-white ${FOCUS_RING}`}
                            >
                                WhatsApp Customer Service
                            </a>
                        </li>
                    </ul>
                </div>
            </Reveal>

            <Reveal className="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 pt-8 text-[11px] text-[#8C837A] sm:flex-row" delay={80}>
                <p>&copy; 2026 Decak Handmade. All rights reserved.</p>
            </Reveal>
        </footer>
    );
}
