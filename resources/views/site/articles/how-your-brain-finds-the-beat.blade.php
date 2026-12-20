@extends('site.layout')
@section('title', 'How Your Brain Finds the Beat | Saagar Verma')
@section('og_title', 'How Your Brain Finds the Beat')
@section('description', 'Why people tap slightly before the click, which tempos feel natural, how the brain keeps a beat it predicts rather than hears, and what tapping studies tell us.')
@section('path', '/articles/how-your-brain-finds-the-beat')
@section('og_image', 'https://saagarverma.com/metronomes/og.png')
@section('content')
<article class="post">
@include('site.articles._top')

<p class="lede">Tap along to a metronome and you will feel perfectly in time. Record your taps and a strange thing shows up: most people tap a little <em>before</em> each click, not on it. That small, consistent error is one of the clues that your brain does not react to a beat. It predicts it.</p>

<h2>Reacting is too slow to keep time</h2>
<p>A simple reaction to a sound, such as pressing a button when you hear a beep, typically takes somewhere around a fifth of a second. If you waited for each click and then tapped, every tap would land about that late, and you would sound sloppy.</p>
<p>That is not what happens. After two or three clicks, people's taps line up with the clicks, give or take a few tens of milliseconds. The only way to do that is to work out when the next click is due and start moving before it arrives. Keeping a beat is a prediction task, not a reaction task.</p>
<p>Psychologists study this with a deliberately plain experiment: tapping a finger in time with a series of clicks, sometimes for thousands of taps. The field is called <em>sensorimotor synchronisation</em>, and the cognitive scientist Bruno Repp wrote two long reviews of it, in 2005 and, with Yi-Huang Su, in 2013. Most of what follows comes from that work.</p>

<h2>Why taps land early</h2>

<figure class="fig">
<svg viewBox="0 0 600 220" role="img" aria-labelledby="b1t"><title id="b1t">A timeline of metronome clicks and finger taps. Each tap lands slightly before its click.</title>
<line class="ln" x1="30" y1="80" x2="580" y2="80" stroke-width="2"/>
<line class="ln" x1="30" y1="160" x2="580" y2="160" stroke-width="2"/>
<text class="t-strong" x="30" y="40" font-size="20">Clicks</text>
<text class="t-strong" x="30" y="205" font-size="20">Taps</text>
<g class="acc" stroke-width="4" stroke-linecap="round">
<line x1="100" y1="58" x2="100" y2="102"/><line x1="220" y1="58" x2="220" y2="102"/><line x1="340" y1="58" x2="340" y2="102"/><line x1="460" y1="58" x2="460" y2="102"/>
</g>
<g class="acc2" stroke-width="4" stroke-linecap="round">
<line x1="88" y1="138" x2="88" y2="182"/><line x1="206" y1="138" x2="206" y2="182"/><line x1="331" y1="138" x2="331" y2="182"/><line x1="447" y1="138" x2="447" y2="182"/>
</g>
<g class="ln-soft" stroke-width="1.5" stroke-dasharray="4 4">
<line x1="100" y1="102" x2="100" y2="160"/><line x1="220" y1="102" x2="220" y2="160"/><line x1="340" y1="102" x2="340" y2="160"/><line x1="460" y1="102" x2="460" y2="160"/>
</g>
<text x="520" y="126" text-anchor="middle" font-size="17">taps a little</text>
<text x="520" y="146" text-anchor="middle" font-size="17">ahead</text>
</svg>
<figcaption>A typical tapping record, not to scale. The taps (blue) land a little before the clicks (gold), and the exact gap wobbles from tap to tap. The average gap is the "negative mean asynchrony".</figcaption>
</figure>

<p>The gap between tap and click is called the <em>asynchrony</em>. Averaged over many taps it is usually negative, meaning early, and researchers call this the <em>negative mean asynchrony</em>. In people without musical training it is often a few tens of milliseconds, up to around 50 or more. Trained musicians show a smaller gap, though usually not zero.</p>
<p>Nobody feels it. Ask people whether they are tapping on the beat and they will say yes. Why the error exists is still debated. One long-standing idea is that the brain lines up the <em>sensations</em>, not the physical events: the feeling of your fingertip hitting the table takes a little longer to register than the sound of a click, so to make the two feel simultaneous your finger has to move a bit early. Other explanations involve how the brain weighs recent intervals. The effect is solid; the reason is not settled.</p>

<h2>Constant small corrections</h2>
<p>Even a good tapper never lands exactly on the beat twice in a row. Each tap is a little early or a little late. What keeps them in time is correction: if one tap lands too early, the next one tends to be shifted later, and vice versa. Repp's reviews describe two kinds of correction:</p>
<ul>
  <li><strong>Phase correction</strong> nudges the timing of the next tap based on the last error. It works automatically and partly without awareness. People adjust to small shifts in a click sequence that they say they did not notice.</li>
  <li><strong>Period correction</strong> changes the tempo you are tapping at. It is slower and more deliberate, and it comes in when the music really speeds up or slows down.</li>
</ul>
<p>This is a good match for what happens on the metronome board in our game, though by a completely different mechanism. Each metronome in the <a href="/metronomes/">Metronome Sync Game</a> gets small pushes from the board that move it earlier or later in its swing, and over many swings those corrections pull the whole crowd onto one beat. Your brain does a similar job with a stream of small timing corrections, using sound instead of a moving board.</p>

<h2>Which tempos feel natural</h2>
<p>There are limits to the speeds at which we can follow a beat. Clicks that come extremely fast blur into a buzz, and the fastest people can tap along with is about 8 to 10 taps per second, mostly for trained musicians. At the other end, when clicks are more than about 1.8 seconds apart, people find it hard to anticipate them and their taps start to look more like reactions.</p>
<p>In between there is a comfortable middle. When adults are asked simply to tap at whatever rate feels natural, with no clicks, they tend to settle somewhere around one tap every 0.6 seconds, about 100 taps a minute, though people vary a lot. A 2006 study by Devin McAuley and colleagues, which tested people across the life span, from young children to older adults, found that this preferred rate is faster in young children and slower in older adults.</p>
<p>The classic mechanical metronome scale runs from 40 to 208 beats a minute, and the game's default tempo is 208 ticks a minute: about 0.29 seconds between ticks. That is quick but still easy to follow, so you can tap along with a synced board.</p>

<h2>A beat you can feel even when it is not there</h2>
<p>A beat is not the same as a sound. Music often leaves the strongest beat silent, puts notes between beats, or holds a note across the beat, and listeners still feel exactly where the beat should be. That is because the beat lives in the listener's prediction, not in the sound.</p>
<p>Several lines of research back this up:</p>
<ul>
  <li><strong>Movement areas join in.</strong> In a 2007 brain-imaging study, Jessica Grahn and Matthew Brett found that areas involved in planning movement, including the basal ganglia and the supplementary motor area, responded more to rhythms with a regular beat than to irregular ones, even when people were lying still and only listening.</li>
  <li><strong>Babies show it very early.</strong> A 2009 study by Istv&aacute;n Winkler and colleagues measured the brain responses of sleeping newborns to a drum rhythm. When the downbeat was left out, their brains reacted more strongly than when a less important beat was left out, which suggests some sense of the beat is present from birth.</li>
  <li><strong>Some animals can do it too.</strong> In 2009, Aniruddh Patel and colleagues tested a sulphur-crested cockatoo called Snowball with the same song played at different speeds. He bobbed his head in time with the music for stretches at several tempos, adjusting when the tempo changed. Patel and John Iversen later proposed that beat keeping depends on close two-way links between the brain's hearing and movement systems.</li>
</ul>

<h2>What this means when you play</h2>
<ul>
  <li>If you tap along to a metronome and feel late, you probably are not. Most people are early.</li>
  <li>Moving helps. Tapping, nodding or swaying makes it easier to hold a beat through a quiet bar, because the movement carries the prediction.</li>
  <li>When a crowd of metronomes is out of step, the clicks are a smear of sound and there is no beat to predict. As the IN STEP number climbs, the clicks gather into one sharp tick and the beat suddenly becomes easy to feel. Switch the game's sound to <strong>Music</strong> to hear that change in a different form.</li>
</ul>

<div class="try">
  <p><strong>Try it yourself.</strong> Start the game with sound on, close your eyes and tap along. The moment you can find a steady beat is usually a little before the counter reaches 100%.</p>
  <a class="go" href="/metronomes/">Play the Metronome Sync Game</a>
</div>

<h2>Related reading</h2>
<ul>
  <li><a href="/articles/why-metronomes-sync">Why do metronomes sync on a moving board?</a></li>
  <li><a href="/articles/how-fast-is-reaction-time">How fast is your reaction time, really?</a></li>
  <li><a href="/articles/resonance-small-pushes">Resonance: how small pushes at the right time add up</a></li>
</ul>

<h2>Sources</h2>
<ol class="sources">
  <li>Repp, B. H. (2005). Sensorimotor synchronization: A review of the tapping literature. <em>Psychonomic Bulletin &amp; Review</em> 12, 969&ndash;992. <a href="https://doi.org/10.3758/BF03206433" rel="noopener" target="_blank">doi:10.3758/BF03206433</a></li>
  <li>Repp, B. H. &amp; Su, Y.-H. (2013). Sensorimotor synchronization: A review of recent research (2006&ndash;2012). <em>Psychonomic Bulletin &amp; Review</em> 20, 403&ndash;452. <a href="https://doi.org/10.3758/s13423-012-0371-2" rel="noopener" target="_blank">doi:10.3758/s13423-012-0371-2</a></li>
  <li>McAuley, J. D., Jones, M. R., Holub, S., Johnston, H. M. &amp; Miller, N. S. (2006). The time of our lives: Life span development of timing and event tracking. <em>Journal of Experimental Psychology: General</em> 135, 348&ndash;367. <a href="https://doi.org/10.1037/0096-3445.135.3.348" rel="noopener" target="_blank">doi:10.1037/0096-3445.135.3.348</a></li>
  <li>Grahn, J. A. &amp; Brett, M. (2007). Rhythm and beat perception in motor areas of the brain. <em>Journal of Cognitive Neuroscience</em> 19, 893&ndash;906. <a href="https://doi.org/10.1162/jocn.2007.19.5.893" rel="noopener" target="_blank">doi:10.1162/jocn.2007.19.5.893</a></li>
  <li>Winkler, I., H&aacute;den, G. P., Ladinig, O., Sziller, I. &amp; Honing, H. (2009). Newborn infants detect the beat in music. <em>PNAS</em> 106, 2468&ndash;2471. <a href="https://doi.org/10.1073/pnas.0809035106" rel="noopener" target="_blank">doi:10.1073/pnas.0809035106</a></li>
  <li>Patel, A. D., Iversen, J. R., Bregman, M. R. &amp; Schulz, I. (2009). Experimental evidence for synchronization to a musical beat in a nonhuman animal. <em>Current Biology</em> 19, 827&ndash;830. <a href="https://doi.org/10.1016/j.cub.2009.03.038" rel="noopener" target="_blank">doi:10.1016/j.cub.2009.03.038</a></li>
  <li>Patel, A. D. &amp; Iversen, J. R. (2014). The evolutionary neuroscience of musical beat perception: the Action Simulation for Auditory Prediction (ASAP) hypothesis. <em>Frontiers in Systems Neuroscience</em> 8, 57. <a href="https://doi.org/10.3389/fnsys.2014.00057" rel="noopener" target="_blank">doi:10.3389/fnsys.2014.00057</a></li>
</ol>
</article>
@include('site.articles._end')
@endsection
