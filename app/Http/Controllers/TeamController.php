<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TeamController extends Controller
{
    private $teamMembers = [
        [
            'id' => 1,
            'name' => 'Mr. Adekunle Omotimirin',
            'role' => 'Partner',
            'image' => 'assets/images/omot.jpg',
            'profile' => [
                'Mr. Adekunle Omotimirin is a distinguished Barrister and Solicitor of the Supreme Court of Nigeria, as well as the esteemed founder and Principal Partner of his legal practice. ',
                'He embarked on his academic odyssey at Obafemi Awolowo University in Ile-lfe, Osun State, Nigeria, where he earned his Bachelor of Laws Degree with Honours (LL.B. Hons.) in 1994. Subsequently, he advanced his education at the Nigerian Law School, Victoria Island, Lagos, Nigeria. Upon the successful culmination of the rigorous one-year program administered by the Council of Legal Education, he was formally admitted to the Nigerian Bar and enrolled at the Supreme Court of Nigeria in 1995.',
                'In addition to his foundational qualifications, Mr. Omotimirin possesses a Master of Laws Degree (LL.M) from the University of Lagos, Nigeria, conferred in 1999.',
                'His dissertation, a comprehensive examination of the ultra vires doctrine, meticulously scrutinizes its relevance to contemporary company law in Nigeria while also undertaking a comparative exploration of its application across diverse jurisdictions.',
                'During his LL.M program at the University of Lagos, he presented several erudite papers on many areas of law, including comparative criminal law, encompassing the nuances of criminal law across jurisdictions, the sentencing and punishment of offenders, plea bargaining and alternative
non-custodial sentencing measures, as well as international law and human rights, among other topics.
Mr. Omotimirin is a distinguished member of the Nigerian Bar Association and a lifetime member of the Nigeria/Britain Association. He is a member of
International Association of Prosecutors and the International Bar Association.',
                'He has remained vigorously involved in legal practice since his admission to the Bar. His professional odyssey encompasses a tenure at the esteemed law firm of Animashaun, Animashaun & Associates, where he adeptly litigated many cases in both trial and appellate courts across Nigeria, securing significant victories and authoring a plethora of incisive and productive legal opinions.',
                "He has played a pivotal role in securing licenses for the establishment, construction, and operation of petroleum refineries in Nigeria and has adeptly processed and facilitated bids for oil blocks' licenses on behalf of several Clients.",
                'Mr. Omotimirin exhibits an exceptional aptitude for adept negotiations and has cultivated an impressive network of contracts across various spectrum of specialized legal and corporate practice, particularly in energy law, with a focus on the petroleum and natural gas sectors of the economy, as well as in the acquisition and licensing of maritime vessels and aircraft.',
                'Mr. Omotimirin possesses extensive knowledge in the real estate sector and has adeptly navigated numerous high-stakes negotiations. He is a CEDR Certified Mediator and has successfully handled several pre-election and election matters with a commendable degree of success.'
            ],
            'socials' => [
                'facebook' => 'https://www.facebook.com/login/',
                'twitter' => 'https://twitter.com/i/flow/login',
                'linkedin' => 'https://www.linkedin.com/login'
            ]
        ],
        [
            'id' => 2,
            'name' => 'Kamoru Adebowale',
            'role' => 'Partner',
            'image' => 'assets/images/pic2.jpg',
            'profile' => [
                "Kamoru Adebowale, a prominent Nigerian legal practitioner, stands as a testament to dedication and excellence in the field of law. With a rich educational background and extensive professional experience, Kamoru Adebowale has made significant contributions to the legal landscape of Nigeria.",
                "Mr. Adebowale Kamoru completed his Bachelor of Laws degree at the prestigious Obafemi Awolowo University in Ile-lfe from 1988 to 1990, followed by the University of Ibadan in Oyo State from 1990 to 1993. He further honed his legal acumen at the Nigeria Law School in Victoria Island, Lagos State, from 1994 to 1995, culminating in the attainment of a Bachelor of Laws (LL.B) with Honors in 1994 and being called to the Nigerian Bar in 1995.",
                "Kamoru Adebowale embarked on his professional journey as a Junior Counsel at Abiola Oshodi & Co. in Abebe Village, Iganmu Lagos, from 1995 to 1996. His stellar performance and unwavering commitment to law practice propelled him to the position of Senior Counsel at Pinheiro & Company, Legal Practitioners in Ilupeju, Lagos State, where he served diligently from 1996 to 2009. He continued to excel within the firm, eventually becoming a Partner at Pinheiro LP (formerly Pinheiro & Company, Legal Practitioners) in Ilupeju, Lagos, from 2016 to October 2025 when he joined Kunle Omotimirin & Company and the  MERCYVILLE LEGAL PRACTITIONERS",
                "Throughout his career, Kamoru Adebowale engaged in active legal practice as a Solicitor and an Advocate, specializing in complex commercial and general civil litigation, with appearances in Nigerian courts up to the Supreme Court.
                In addition to his illustrious career trajectory, Kamoru Adebowale obtained professional qualifications such as becoming a Chartered Arbitrator of the Chartered Institute of Arbitrators (U.K) (MCIArb) in 2021 and securing accreditation as an Insolvency Practitioner by the Corporate Affairs Commission in the same year. His expertise and dedication were further recognized with his appointment as a Notary Public of Nigeria in 2021. Kamoru Adebowale's commitment to excellence is evident through his active participation in various professional associations and clubs, including the Nigeria Bar Association, International Bar Association, Business Recovery & Insolvency Practitioners Association of Nigeria, Chartered Institute of Arbitrators (U.K), Lagos Country Club, and Lion's Club International.",
                "Kamoru Adebowale's has delivered impactful papers over the years including \"Modern Trends and Requirement for Drafting Briefs and Pleadings\" delivered at the Lagos Court of Arbitration in 2017, \"Receivership Regime in Nigeria: Application & Scope\" delivered at the workshop organized by the Nigeria Deposit Insurance Corporation in Abuja, Nigeria. ",
                "His article on the \"Award of Pre-judgment Interest: Time is Now for Legislation,\" published in the Journal of Commercial Law, highlights his intellectual contributions to the legal discourse.
                In conclusion, Kamoru Adebowale's journey from a dedicated student to a distinguished legal practitioner exemplifies perseverance, excellence, and a commitment to continuous learning. His accomplishments, spanning educational milestones, professional achievements, affiliations, and contributions to the legal field, underscore his significant impact and influence within the Nigerian legal landscape. Kamoru Adebowale serves as an inspiration to aspiring legal professionals, embodying the values of integrity, expertise, and dedication in his illustrious career."
            ],
            'socials' => [
                'facebook' => 'https://www.facebook.com/login/',
                'twitter' => 'https://twitter.com/i/flow/login',
                'linkedin' => 'https://www.linkedin.com/login'
            ]
        ],

    ];

    // Teams page
    public function index()
    {
        return view('teams', ['teamMembers' => $this->teamMembers]);
    }

    // Single team member detail page
    public function show($id)
    {
        $member = collect($this->teamMembers)->firstWhere('id', $id);

        if (!$member) {
            abort(404);
        }

        return view('team-detail', ['member' => $member]);
    }
}
