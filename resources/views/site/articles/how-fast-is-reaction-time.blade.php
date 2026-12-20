@extends('site.layout')
@section('title', 'How Fast Is Your Reaction Time, Really? | Saagar Verma')
@section('og_title', 'How Fast Is Your Reaction Time, Really?')
@section('description', 'What a reaction is made of, why we answer a sound faster than a light, why more choices slow us down (Hick\'s law), and how good players use prediction to seem faster than their reflexes allow.')
@section('path', '/articles/how-fast-is-reaction-time')
@section('og_image', 'https://saagarverma.com/swipe-theory/og.png')
@section('content')
<article class="post">
@include('site.articles._top')

<p class="lede">A young adult pressing a button as soon as a light comes on takes about a fifth of a second. For a sound it is a little quicker. Add a choice, such as "left button for red, right button for green", and the time goes up. Yet tennis players return serves and cricket batters hit fast bowling that should, on paper, be too quick to answer. The difference is prediction: the best players are not reacting faster, they are reacting earlier.</p>

<h2>What a reaction is made of</h2>
<p>Reaction time is the gap between something happening and you starting to respond. It is not one thing but a chain of steps, and each one takes time:</p>
<ol>
  <li><strong>Sensing.</strong> Light has to be turned into nerve signals by the cells of the retina, or sound by the hair cells of the inner ear.</li>
  <li><strong>Getting the message in.</strong> Those signals travel along nerves to the brain.</li>
  <li><strong>Deciding.</strong> The brain works out what the signal means and which response goes with it.</li>
  <li><strong>Sending the command.</strong> A signal travels from the brain down to the muscles.</li>
  <li><strong>Moving.</strong> The muscles contract and the finger, foot or hand starts to move.</li>
</ol>
<p>Psychologists separate two kinds of test. In a <em>simple reaction time</em> test there is one signal and one response: press the button when the light appears. In a <em>choice reaction time</em> test there are several possible signals, each with its own response. The deciding step is almost free in the first kind and does real work in the second.</p>

<h2>Sound is answered faster than light</h2>
<p>The commonly quoted averages for simple reaction time in college-age adults, from work summarised by the psychologist Alan Welford, are about 190 milliseconds for a light and about 160 milliseconds for a sound. A 2015 study of 120 medical students by Aditya Jain and colleagues found the same ordering: auditory reactions were reliably faster than visual ones.</p>
<p>Part of the reason is the sensing step. The ear converts sound into nerve signals mechanically and very quickly, while the retina's chemistry is slower. Jain and colleagues, citing earlier work, give about 8 to 10 milliseconds for an auditory signal to reach the brain and about 20 to 40 milliseconds for a visual one.</p>
<p>This is one reason sprint races start with a gun or a beep, not a light. It also explains why a game feels more responsive with sound: a click when a blocked object hits the shield reaches your brain slightly before the picture of it does.</p>

<h2>The 0.1 second rule in sprinting</h2>
<p>Athletics takes reaction time seriously enough to make a rule of it. Starting blocks in major sprint races contain sensors, and a reaction measured as faster than 0.100 seconds after the gun counts as a false start. The idea is that nobody can genuinely react that quickly, so anyone who does must have guessed.</p>
<p>The rule is debated. In 2007 the sports scientists Pain and Hibbs measured sprint starts with instrumented blocks and found that five of their nine athletes had average reaction times under 100 milliseconds in at least one condition, and that the nerve-and-muscle part of the response could be under 85 milliseconds. The lesson for the rest of us is that the true floor of human reaction is lower than everyday experience suggests, but only for a single expected signal with a single practised response.</p>

<h2>More choices, more time: Hick's law</h2>
<p>In 1952 the British psychologist William Edmund Hick ran an experiment with ten lamps and ten keys. When one lamp lit up, the person pressed the matching key. The more lamps that could possibly light, the longer people took. A year later Ray Hyman confirmed and extended the result in the United States.</p>
<p>What they found was not a straight line. Going from one choice to two adds a lot. Going from seven to eight adds very little. The time grows with the logarithm of the number of choices, which is roughly the number of yes-or-no questions you would need to narrow the options down to one:</p>
<p class="eq">reaction time &asymp; a + b &times; log<sub>2</sub>(n + 1)</p>
<p>Here <em>n</em> is the number of equally likely choices, and <em>a</em> and <em>b</em> are numbers that depend on the person and the task. The "+ 1" is usually explained as counting one more possibility: that no signal comes at all.</p>

<figure class="fig">
<svg viewBox="0 0 600 300" role="img" aria-labelledby="rt1t"><title id="rt1t">A curve showing Hick's law. Reaction time rises steeply from one choice to two or three, then flattens as the number of choices goes up to eight.</title>
<line class="ln" x1="80" y1="240" x2="550" y2="240" stroke-width="2"/>
<line class="ln" x1="80" y1="240" x2="80" y2="40" stroke-width="2"/>
<path class="acc" d="M80.0 230.0 L86.6 224.7 L93.1 219.7 L99.7 214.9 L106.3 210.3 L112.9 205.9 L119.4 201.6 L126.0 197.5 L132.6 193.6 L139.1 189.8 L145.7 186.1 L152.3 182.6 L158.9 179.1 L165.4 175.8 L172.0 172.6 L178.6 169.4 L185.1 166.4 L191.7 163.4 L198.3 160.6 L204.9 157.7 L211.4 155.0 L218.0 152.3 L224.6 149.7 L231.1 147.2 L237.7 144.7 L244.3 142.3 L250.9 139.9 L257.4 137.6 L264.0 135.3 L270.6 133.0 L277.1 130.9 L283.7 128.7 L290.3 126.6 L296.9 124.6 L303.4 122.5 L310.0 120.5 L316.6 118.6 L323.1 116.7 L329.7 114.8 L336.3 112.9 L342.9 111.1 L349.4 109.3 L356.0 107.6 L362.6 105.8 L369.1 104.1 L375.7 102.5 L382.3 100.8 L388.9 99.2 L395.4 97.6 L402.0 96.0 L408.6 94.4 L415.1 92.9 L421.7 91.4 L428.3 89.9 L434.9 88.4 L441.4 87.0 L448.0 85.6 L454.6 84.1 L461.1 82.7 L467.7 81.4 L474.3 80.0 L480.9 78.7 L487.4 77.3 L494.0 76.0 L500.6 74.7 L507.1 73.4 L513.7 72.2 L520.3 70.9 L526.9 69.7 L533.4 68.5 L540.0 67.3" stroke-width="3.5" stroke-linecap="round"/>
<circle class="f-acc" cx="80" cy="230" r="5"/><circle class="f-acc" cx="145.7" cy="186.1" r="5"/><circle class="f-acc" cx="211.4" cy="155" r="5"/><circle class="f-acc" cx="277.1" cy="130.9" r="5"/><circle class="f-acc" cx="342.9" cy="111.1" r="5"/><circle class="f-acc" cx="408.6" cy="94.4" r="5"/><circle class="f-acc" cx="474.3" cy="80" r="5"/><circle class="f-acc" cx="540" cy="67.3" r="5"/>
<text x="80" y="264" text-anchor="middle" font-size="18">1</text>
<text x="145.7" y="264" text-anchor="middle" font-size="18">2</text>
<text x="211.4" y="264" text-anchor="middle" font-size="18">3</text>
<text x="277.1" y="264" text-anchor="middle" font-size="18">4</text>
<text x="342.9" y="264" text-anchor="middle" font-size="18">5</text>
<text x="408.6" y="264" text-anchor="middle" font-size="18">6</text>
<text x="474.3" y="264" text-anchor="middle" font-size="18">7</text>
<text x="540" y="264" text-anchor="middle" font-size="18">8</text>
<text x="310" y="292" text-anchor="middle" font-size="19">number of equally likely choices</text>
<text x="96" y="52" font-size="19">extra reaction time</text>
<text class="t-acc" x="330" y="170" font-size="18">big jump early,</text>
<text class="t-acc" x="330" y="192" font-size="18">small steps later</text>
</svg>
<figcaption>The shape of Hick's law. Each extra choice adds time, but less than the one before. The exact numbers vary from person to person, so the vertical axis shows only the shape.</figcaption>
</figure>

<p>Hick's law is used well beyond the lab. Interface designers use it to argue for short menus, and coaches use it to explain why a player who can read the situation, ruling options out early, looks so much quicker than one who cannot.</p>

<h2>Expecting it changes everything</h2>
<p>Lab numbers come from people sitting still, waiting for a known signal. Real life is messier, and surprise is expensive. In a 2000 review of studies on how quickly drivers brake, Marc Green estimated about 0.7 seconds when the driver is expecting to brake, about 1.25 seconds for an unexpected but common event such as the car ahead braking, and about 1.5 seconds for a true surprise. Later research has argued that some of these values are too long, but the main point stands: whether you are expecting the event matters far more than how fast your nerves are.</p>
<p>This also works in your favour. If you know <em>what</em> is coming and roughly <em>when</em>, your brain can prepare the response in advance, so the deciding step is almost done before the signal arrives.</p>

<h2>Prediction: reacting before it happens</h2>
<p>A fast bowler in cricket sends the ball to the batter in little more than half a second, and it bounces off the pitch on the way. In a 2000 study, Michael Land and Peter McLeod tracked batters' eyes and found a clear pattern. They watch the ball leave the bowler's hand, then make a quick eye movement to the place where they <em>expect</em> it to bounce, arriving before the ball does. They follow it for a short time after the bounce, and that is enough to judge where and when it will arrive. The better batters made that first predictive eye movement sooner.</p>
<p>In other words, skilled players do not wait for the ball to be close. They use the early part of its flight to work out the rest, and start moving while the slower reaction chain is still catching up.</p>

<h2>What this means in Protect Pumpkin!</h2>
<p>Our game <a href="/swipe-theory/">Protect Pumpkin!</a> is a small, friendly reaction test. Things fall or fly toward a cat, and you move a shield to block them. It also shows every idea above in action:</p>
<ul>
  <li><strong>Each world has only a few kinds of threat.</strong> Once you have seen how snowballs arc or how a UFO's bolts fly straight at the cat, you are no longer choosing between many unknown possibilities. Fewer effective choices means faster responses, exactly as Hick's law predicts.</li>
  <li><strong>Watch the start of the path, like a batter.</strong> Objects appear well before they arrive, and their paths are smooth. Look at where something starts and which way it is heading, and you can move before it is close.</li>
  <li><strong>Keep the shield near Pumpkin.</strong> Every path ends at the cat, so a shield parked just above his head needs only a small move. Short movements are quicker and more accurate than long ones.</li>
  <li><strong>Use the sound.</strong> Blocks and hits make different noises. Because hearing is quicker than seeing, sound gives you early feedback on what just happened.</li>
</ul>
<div class="note">
  <p><strong>Practice is real.</strong> Your nerves do not get much faster with practice, but the deciding step does. Learning patterns removes choices, and that is where most of the improvement in any reaction game comes from.</p>
</div>

<div class="try">
  <p><strong>Try it yourself.</strong> Play a few levels of Protect Pumpkin! and notice how the second try at a level feels slower and calmer than the first, even though the objects move at the same speed.</p>
  <a class="go" href="/swipe-theory/">Play Protect Pumpkin!</a>
  <a class="go alt" href="/articles/protect-pumpkin-guide">Read the Protect Pumpkin! guide</a>
</div>

<h2>Related reading</h2>
<ul>
  <li><a href="/articles/protect-pumpkin-guide">Protect Pumpkin! tips for every world and Endless mode</a></li>
  <li><a href="/articles/how-your-brain-finds-the-beat">How your brain finds the beat</a></li>
  <li><a href="/articles/why-satisfying-videos-feel-satisfying">Why satisfying videos feel satisfying</a></li>
</ul>

<h2>Sources</h2>
<ol class="sources">
  <li>Jain, A., Bansal, R., Kumar, A. &amp; Singh, K. D. (2015). A comparative study of visual and auditory reaction times on the basis of gender and physical activity levels of medical first year students. <em>International Journal of Applied and Basic Medical Research</em> 5(2), 124&ndash;127. <a href="https://doi.org/10.4103/2229-516X.157168" rel="noopener" target="_blank">doi:10.4103/2229-516X.157168</a></li>
  <li>Hick, W. E. (1952). On the rate of gain of information. <em>Quarterly Journal of Experimental Psychology</em> 4(1), 11&ndash;26. <a href="https://doi.org/10.1080/17470215208416600" rel="noopener" target="_blank">doi:10.1080/17470215208416600</a></li>
  <li>Hyman, R. (1953). Stimulus information as a determinant of reaction time. <em>Journal of Experimental Psychology</em> 45(3), 188&ndash;196. <a href="https://doi.org/10.1037/h0056940" rel="noopener" target="_blank">doi:10.1037/h0056940</a></li>
  <li>Pain, M. T. G. &amp; Hibbs, A. (2007). Sprint starts and the minimum auditory reaction time. <em>Journal of Sports Sciences</em> 25(1), 79&ndash;86. <a href="https://doi.org/10.1080/02640410600718004" rel="noopener" target="_blank">doi:10.1080/02640410600718004</a></li>
  <li>Green, M. (2000). "How long does it take to stop?" Methodological analysis of driver perception-brake times. <em>Transportation Human Factors</em> 2(3), 195&ndash;216. <a href="https://doi.org/10.1207/STHF0203_1" rel="noopener" target="_blank">doi:10.1207/STHF0203_1</a></li>
  <li>Land, M. F. &amp; McLeod, P. (2000). From eye movements to actions: how batsmen hit the ball. <em>Nature Neuroscience</em> 3, 1340&ndash;1345. <a href="https://doi.org/10.1038/81887" rel="noopener" target="_blank">doi:10.1038/81887</a></li>
</ol>
</article>
@include('site.articles._end')
@endsection
