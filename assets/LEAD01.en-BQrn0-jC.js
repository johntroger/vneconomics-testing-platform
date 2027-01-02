const e=`> Lesson question: **does a low survey score prove that a manager is poor?**

After this lesson, you can compute team averages, read a correlation and write a conclusion about a leader with clear limits *(CLO1, CLO2)*.

## 1. Open the data

Download [team_survey.csv](https://staging-store.vneconomics.com/assets/lead01/team_survey.csv): 96 rows, one anonymous employee each. Four questions about the manager are rated from 1 to 5: clear goals, useful feedback, feels heard, treated fairly. The mean of the four is called the **leadership score**. The data were simulated by computer.

| Team | Leadership score | Satisfaction | Performance | Left |
| :--- | :---: | :---: | :---: | :---: |
| CS1 | 3.88 | 3.67 | 71.7 | 1 |
| **CS2** | **2.75** | **2.33** | **70.2** | **5** |
| CLEAN1 | 3.50 | 3.83 | 70.3 | 3 |
| CLEAN2 | 3.10 | 3.25 | 69.2 | 2 |
| REPAIR1 | 3.67 | 3.50 | 74.2 | 2 |
| REPAIR2 | 2.98 | 3.00 | 67.5 | 3 |
| SALES | 3.35 | 3.33 | 69.2 | 1 |
| BACK | 3.79 | 3.50 | 68.7 | 1 |

In a spreadsheet use AVERAGEIF for team means and CORREL for correlations. CS2 is lowest on both leadership score and satisfaction and lost the most people, yet ranks fourth of eight on performance.

## 2. From numbers to questions

> [!EXAMPLE] Example 5: Leadership score and the decision to leave
> **Data:** split the 96 into two groups. Those rating their manager 3.5 or more: 49 people, 4 left. Those rating below 3.5: 47 people, 14 left.
>
> **Sum:** 4 / 49 = 8.2% and 14 / 47 = 29.8%. The second group leaves 29.8 / 8.2 = 3.6 times as often.
>
> **Conclusion:** views of the manager go together with leaving. That is worth investigating and not enough to convict anyone.

The correlation between satisfaction and performance in the file is **0.30**: a link, but a weak one. Its square is 0.09, so about 9% of the differences in performance go with differences in satisfaction; the other 91% come from elsewhere. The 0.30 is no accident: Lesson 4.3 shows that real research found the same size.

## 3. Three traps

1. **Correlation is not cause.** A poor manager may drive people out. Or the team works nights, and so both dislikes the boss and leaves.
2. **Small groups swing widely.** Each team has only 12 people. One person staying or leaving moves the rate by 1 / 12 = 8.3 percentage points.
3. **The halo effect.** People who like the boss rate all four questions high. Four questions look like four pieces of evidence and may be only one.

> [!TIP] Write conclusions in three sentences
> Sentence one: what the data show. Two: what else could explain it. Three: whom to ask next, and what. A conclusion without sentence two is an accusation.

> [!WARNING] A common mistake
> Posting every manager's score on the notice board. In the next survey all scores look lovely, and you have lost your thermometer.

## Exercises and self-check

1. Recompute the leadership score of REPAIR2 from the file and compare it with the table.
2. Write three sentences on the former CS2 manager using the pattern above.
3. If CS2 cuts leavers from 5 to 2, how much does the firm save each year?

> [!NOTE] Answers
> Question 1: the four means are 2.92, 2.92, 2.75 and 3.33; their mean is 2.98. Question 2: a good answer states that 5 of 12 left and the score is 2.75, gives another explanation such as shifts or software, and suggests exit interviews. Question 3: 3 × 24 = VND 72 million.

> Source: data simulated by our editors; every number is computed from the file.`,t="Informal leadership",n="Leader, followers and situation together produce the outcome.",o="Attribution error",s="Blaming others' failures on character and our own on circumstances.",a="Turnover rate",i="People who left in the period divided by headcount.",r="360-degree feedback",h="A process of influencing a group toward shared goals",l="Which three parts make up the interactional frame?",d="The style is wrong and CS1 was lucky",c="CS2 staff are less capable",u="CS2 has just lost many colleagues and has no trust yet, so a reminder sounds like a threat. Nothing in the data shows they are less capable.",m="20% and VND 300 million",p="Not enough to conclude; cost the turnover and ask why people left",f="Manager A is better because the target was beaten",g="Poor managers cause leaving, case closed",w=`> Lesson question: **must a democratic leader put everything to a vote?**

After this lesson, you can choose an autocratic, democratic or free-rein style for a specific task and sort a day's work into managerial roles *(CLO1, CLO5)*.

## 1. Three classic styles

In the 1930s Kurt Lewin and colleagues had groups of children do crafts under three kinds of adult leader. The classification is still in use:

| Style | Who decides? | Fits when | Risk |
| :--- | :--- | :--- | :--- |
| Autocratic | The leader | Emergencies, danger, complete beginners | Dependence, silence, hidden anger |
| Democratic | The group contributes, the leader is accountable | Good ideas and commitment are both needed | Slow, endless meetings |
| Free rein | Each person | Skilled, self-driven people, creative work | Neglect if people are not ready |

Democratic does not mean voting. It means that those affected **speak before the decision** and learn the reason after it. The leader still decides and still answers for it.

> [!EXAMPLE] Example 5: One day, three styles
> **8:10:** a technician reports a gas leak in a customer's home. Linh orders: "Shut the valve, take the customer outside, call the emergency service." Autocratic, and right.
>
> **14:00:** the Tet roster. Linh states three fixed conditions, the team builds the schedule, Linh settles the two gaps left. Democratic.
>
> **16:00:** Thu rewrites the apology message for customers. Linh gives only the purpose and a Friday deadline. Free rein.
>
> **Conclusion:** styles are tools, not personality. Good leaders own all three and know when to take out which.

## 2. What do managers really do all day?

Henry Mintzberg followed executives around and found their days broken into scraps and constant interruptions, unlike the calm planning in textbooks. He sorted the work into ten roles in three groups:

- **People (3):** figurehead, leader, liaison.
- **Information (3):** monitor, disseminator, spokesperson.
- **Decisions (4):** entrepreneur, disturbance handler, resource allocator, negotiator.

> [!EXAMPLE] Example 6: Linh audits one day
> **Data:** logged over 8 hours: handling incidents 210 minutes, answering calls in place of staff 120, meetings and reports 90, talking with the team 30, other 30.
>
> **Sum:** 480 minutes in total. The "leader" role in the sense of developing people got only 30 / 480 = 6.3%, while firefighting and doing others' work took 330 / 480 = 68.8%.
>
> **Conclusion:** Linh is still doing the job of the best employee. The hardest shift on becoming a manager is to stop doing it yourself.

> [!TIP] Book time for people first
> Open next week's calendar and block two 60-minute slots for talking with the team. Urgent things find their own place; important ones do not.

> [!WARNING] A common mistake
> Calling neglect "empowerment". Free rein is right only when the person is able and knows the purpose; otherwise it is absence.

## Exercises and self-check

1. Match three tasks with a style: choosing the team shirt color, evacuating at a fire alarm, a promotional video by a skilled film-maker.
2. Log one of your days in four groups: your own work, doing others' work, meetings, talks that develop others.
3. A team has 200 forms, 164 satisfied. What is the rate, and how many bad forms must be dropped to "reach" 85%? Why not do it?

> [!NOTE] Answers
> Question 1: democratic, autocratic, free rein. Question 2: there is no single answer; if "doing others' work" is above 25%, read Lesson 5.8 early. Question 3: 164 / 200 = 82%; dropping 7 gives 164 / 193 = 85.0%. Do not, because it destroys evidence and the cause of the complaints is untouched.

> Source: Lewin's experiments and Mintzberg's ten roles are common knowledge in management textbooks; Linh's figures are assumed.`,y="Values",b="The four-question test",k="Care for the task",v="Managerial grid",A="Those affected speak before the decision; the leader stays accountable.",T="Neuroticism",x="48% of people with good traits become leaders",L="0.48 squared is about 0.23. Skills, the group and the situation leave plenty of room.",C="State what was observed and ask if there is something to know",q='"That other firm does far worse" is which kind of justification?',I="A noble purpose",S="Shifting responsibility",W="Comparing with worse",E="Because strict always works better",z="Because style is inborn",j="Democratic, with a quick vote",N="120 / 150 = 80%. Dropping 9 gives 120 / 141 = 85.1%, pretty on paper, but it fails the question of being public.",D="Drop the talks to fight fires faster",P="Work two more hours each evening",O=`> Lesson question: **Linh holds the appointment letter, so why does the team still look to Hanh?**

After this lesson, you can tell apart power, influence and influence tactics; recognize the five sources of power in a real group *(CLO2)*.

## 1. Three words often confused

- **Power** is the capacity to make others change. It is like a battery: present, though not always in use.
- **Influence** is the change that has happened in what others think or do.
- **Influence tactics** are what you do to use power: explaining, consulting, pressing.

Power is not bad in itself. A rescuer needs it, and so does a bully. What matters is where it comes from and whom it serves.

## 2. Five sources of power

French and Raven proposed this division in 1959. The first three come with the chair, the last two with the person:

| Source | People follow because | In CS2 |
| :--- | :--- | :--- |
| Legitimate | "It goes with the position" | Linh approves leave requests |
| Reward | They want something | Linh recommends quarterly bonuses |
| Coercive | They fear the outcome | Linh can write up a violation |
| Expert | This person knows the work | Hanh, Thu and in part Linh |
| Referent | They like and want to resemble the person | Hanh |

> [!EXAMPLE] Example 1: A power map of CS2
> **Data:** Linh asks the 12 privately: "When stuck, whom do you ask first?" Seven say Hanh, three say Thu, one says Linh, one looks it up alone.
>
> **Analysis:** Linh holds all three powers of the chair, yet 10 of 12 people turn to Hanh and Thu. If Linh treats Hanh as a rival, the team will have to pick sides.
>
> **Conclusion:** Linh asks Hanh to lead the training of newcomers and says why in public. Power that is recognized becomes an ally.

## 3. Followers have power too

Staff can slow the work, hold back information or leave. The more a leader uses coercion, the more staff use these quiet powers. Expert and referent power take time to build but go with you to any firm; the chair's power is handed back with the office key.

> [!TIP] Three tasks for a new manager's first week
> Ask each person what blocks their work most; remove at least one block within the week; say publicly what you learned and from whom. All three feed expert and referent power.

> [!WARNING] A common mistake
> Opening with coercion "to establish authority". People obey while you are there, and you must be there forever.

> Source: the five sources by French and Raven (1959) are common knowledge in textbooks; the example is invented.`,R=`> Lesson question: **when should you stand up and leave the negotiating table?**

After this lesson, you can identify your best alternative and the zone of agreement, and find the interests behind both positions *(CLO3)*.

## 1. Know your way out before you sit down

Your **best alternative** (BATNA) is what you will do if there is no deal. It sets your **walk-away point**: beyond it, leaving beats signing. People with a good alternative speak slowly and gently because they are not afraid.

> [!EXAMPLE] Example 4: A contract for 200 uniforms
> **Data:** Tidy Home holds another quote of VND 310 thousand per set, so it will not pay above 310. The workshop needs at least 270 thousand to profit. The workshop opens at 340.
>
> **Sum:** the zone of agreement runs from 270 to 310, a width of 40 thousand per set, or 200 × 40 = VND 8,000 thousand, that is 8 million, to share. A deal at 285 gives Tidy Home 25 thousand and the workshop 15 thousand per set.
>
> **Conclusion:** knowing that 310 is your walk-away point, the opening 340 does not alarm you.

## 2. Positions and interests

A **position** is what people demand. An **interest** is why they demand it. Arguing over positions leaves only winning, losing or splitting the difference; uncovering interests often reveals a third way.

> [!EXAMPLE] Example 5: Who works on New Year's Day?
> **Positions:** Khai and Thu both say "I am not working on New Year's Day".
>
> **Interests:** Linh asks "what makes that day important?" Khai must take his mother home and the bus leaves at 6 in the morning. Thu only wants lunch with the family.
>
> **Third way:** Khai takes the whole day off and works on the fourth; Thu takes the evening shift from 17:00. Nobody gives up what they need.
>
> **Conclusion:** drawing lots would be 10 minutes faster and leave someone resentful all year.

## 3. Prepare on one sheet

1. What do I want, and **why**?
2. My alternative, and theirs?
3. My walk-away point (written down before entering the room).
4. What is cheap for me but valuable to them: early payment, flexible dates, a referral?
5. Which objective standard do both accept: market price, rules, precedent?

> [!TIP] Silence after the number
> State your price, one reason, then stop. Whoever keeps talking usually lowers the price for you.

> [!WARNING] A common mistake
> Splitting the difference to finish quickly. Halfway between two unreasonable numbers is still unreasonable, and both real interests may still lie on the table.

> Source: BATNA, the zone of agreement and interest-based negotiation come from the Harvard school and are common knowledge; examples are invented. The syllabus asks for negotiation in CLO3, so this lesson was added.`,F="Power",M="Referent power",H="Zone of possible agreement",V="Legitimate and reward",G="Pressure",B="Rational persuasion",K="Recognized power becomes a shared resource; denied, it turns into quiet resistance.",X="Let the senior one have it",Y="There is no zone",Q="A proposal costs VND 36 million; each employee kept saves VND 24 million. How many must be kept at least for a gain?",U="3 people",J="4 people",_="Competing: hold the safety rule firmly, explain afterward",$="Which sentence is task conflict?",Z='"I think this 12% leaves out the shipping cost"',ee='"She only wants to please the boss"',te=`> Lesson question: **why do only three people work in a project group of eight?**

After this lesson, you can tell a group from a team, compute the number of links in a group, recognize its stage and choose how to lead *(CLO2, CLO4)*.

## 1. A group is not yet a team

Ten people waiting for a lift are a crowd. Twelve people in one room with separate targets are a **group**. A **team** shares a goal, depends on one another and answers together for the result. Not every job needs a team: if adding individual results is enough, let people work alone and faster.

> [!EXAMPLE] Example 4: Add people, add how many links?
> **Formula:** the number of pairs in a group of n is n × (n - 1) / 2.
>
> **Sum:** 4 people have 6 pairs; 8 have 28; 12 have 66.
>
> **Conclusion:** three times the people means 11 times the links. Linh divides CS2 into three units of 4, with 6 pairs each and a lead that rotates monthly.

## 2. Three invisible forces

- **Roles:** those who drive the task, those who tend relations and also those who disrupt. Role conflict arises when one person gets two opposite demands.
- **Norms:** unwritten rules. "Nobody leaves before the boss here" is a norm even though nobody announced it.
- **Social loafing:** when contributions blend together, people try less. The cure: smaller groups, a name on each piece and visible results.

## 3. Five stages

| Stage | Signs | The leader should |
| :--- | :--- | :--- |
| Forming | Polite, cautious | State goals and roles; let people meet |
| Storming | Quarrels, camps, testing limits | Keep conflict on the task, teach how to disagree |
| Norming | Agreements, inside jokes | Write the agreements down, hand over some power |
| Performing | Solve problems themselves | Remove obstacles, step back |
| Adjourning | Project ends, people leave | Give credit, draw lessons |

Tuckman's model is a map, not a timetable. One newcomer or a new boss may send the team back to storming. Linh's CS2, though side by side for almost a year, is right there.

> [!TIP] Write team rules in 15 minutes
> Ask the group: what annoyed you in past groups? Turn each point into a positive rule, five at most, signed by all. Use it in your project group this week.

> [!WARNING] A common mistake
> Stamping out every argument. A team forced to skip storming carries the conflict into the next stage as silence.

> Source: Tuckman's five stages and social loafing are common knowledge; the example is invented.`,ne="Can do × will get × worth it; one zero makes the product zero.",oe="Equity theory",se="Autonomy, competence, relatedness.",ae="Social loafing",ie="Groupthink",re="A working air conditioner",he="Keep the old promise and publish how bonuses are computed",le="Double the bonus",de="The product is only 0.081 because the person does not believe the reward will come. Skill and value are already high.",ce='"By 31 March cut late orders from 14% to 8%, reviewed every Monday"',ue="Happiness surely makes people better",me="30% of staff are satisfied",pe="A moderate link, many other factors, and unclear which causes which",fe="A group grows from 5 to 10 people. How does the number of pairs change?",ge="From 5 to 10",we="From 10 to 45",ye="Everyone writes ideas down before discussion",be="Writing first preserves independent views before anyone is swayed. The other three all push toward early agreement.",ke="Ten people meet for 2 hours at VND 80 thousand per person-hour to choose a pen. Which comment is sensible?",ve="It costs VND 160 thousand, acceptable",Ae="It costs nothing since everyone is on salary",Te="Listening, open questions, disagreeing on the task and not the person; notes show everyone spoke.",xe="Logs based on real events, a correct diagnosis of the weak part, one change measured before and after.",Le=`> Lesson question: **it was posted in the group, so why did five people still get it wrong?**

After this lesson, you can write a work message with all four parts, choose a fitting channel and check understanding *(CLO3)*.

## 1. Four parts of a message

Listeners need answers to four questions: **what**, **why**, **what I must do**, **by when**. Without "why", people act like machines. Without "what I must do", everyone assumes someone else will.

- Before: "From tomorrow please pay attention to confirming bookings!"
- After: "Last week 11 customers waited and nobody came, because bookings were not confirmed. From Monday, whoever takes the call sends the confirmation before 5 p.m. the day before. The template is pinned. If something blocks you, reply below before noon tomorrow."

## 2. Choose the channel by difficulty

| Content | Channel | Why |
| :--- | :--- | :--- |
| Figures, schedules, procedures | Text, tables, short videos | People need to look again |
| Ideas needing quick input | Shared board, short poll | Quiet people get a place |
| Sensitive topics, hard feedback | Face to face or video call | Faces and instant questions matter |
| Major change | Say it in person, then in writing | First to feel, then to consult |

> [!EXAMPLE] Example 2: How many people really know?
> **Data:** Linh posts the new rule in the group. Of 12 people, 9 have seen it and 6 correctly answer "by what time must you confirm?"
>
> **Sum:** 9 / 12 = 75% have seen it; 6 / 12 = 50% have understood.
>
> **Conclusion:** "seen" is not "understood". Linh repeats it in the 8-minute meeting and invites Dat to restate it in Dat's own words.

## 3. Ask to learn whether it landed

"Does everybody understand?" nearly always gets "yes". Ask something that uses the information: "A customer books Saturday afternoon; when do you send the message?" If the answer is wrong, look first at how you said it.

> [!TIP] One message, one matter
> A message with three requests usually gets one done. If you must combine, number the lines and put a name at the start of each.

> [!WARNING] A common mistake
> Giving sensitive feedback by text at 11 p.m. Text has no voice, so the reader adds the worst one.

> Source: the channel advice sums up common experience; the figures are assumed.`,Ce=`> Lesson question: **when a whole team is stressed, will a meditation class fix it?**

After this lesson, you can recognize sources of stress, compare demands with resources, and choose work-level measures before personal ones *(CLO2, CLO4)*.

## 1. Neither too tight nor too loose

Moderate pressure keeps us alert; too little bores us; too much for too long harms judgment, temper and health. The more complex the task, the less pressure it bears: folding towels under pressure is fine, calming a crying customer is not.

Gallup's 2025 measure: 13% of workers in Vietnam reported a lot of stress the day before, below Southeast Asia (25%) and the world (40%). A low national figure does not mean your team is fine: averages hide individuals.

## 2. Demands and resources

Stress grows when **demands** (volume, hard customers, hours) exceed **resources** (people, time, say, support). There are two sides to adjust, and the leader holds much of both.

> [!EXAMPLE] Example 6: Count the load before saying "hang in there"
> **Data:** a call takes 7 minutes on average including notes. An agent has 480 minutes, 378 after breaks and meetings. This week each gets 66 calls a day.
>
> **Sum:** 378 / 7 = 54 calls at most. 66 - 54 = 12 calls over, that is 84 extra minutes per person per day.
>
> **Conclusion:** the problem is arithmetic, not spirit. Linh moves "has the worker left yet?" to automatic messages, removing 13 calls per person.

## 3. Signs and responses

- **Signs of burnout:** tiredness that rest does not cure, coldness to customers, a sense that nothing one does matters.
- **At work level:** cut useless tasks, add people at peak hours, allow shift swaps, set clear priorities.
- **At personal level:** sleep, exercise, muted notifications, someone to talk to.
- **When it is beyond you:** if someone shows signs of danger to themselves, stay with them, inform those responsible and help them reach a professional. You are a manager, not a doctor.

> [!TIP] A two-second thermometer
> At the start of the meeting everyone shows 1 to 5 fingers for today's energy. Anyone showing 1 or 2 two days in a row gets a private word that day.

> [!WARNING] A common mistake
> Teaching breathing to someone given one and a half jobs. Personal measures help once the load is reasonable; they do not replace that.

> Source: [Gallup, Vietnam data page](https://www.gallup.com/workplace/707642/state-global-workplace-vietnam-country-level-data.aspx); the demands and resources frame is common knowledge; the example is invented.`,qe=`> Lesson question: **"faster to do it myself" is true today, so where is the mistake?**

After this lesson, you can choose what to delegate, compute the time payback and delegate at a fitting level of autonomy *(CLO5)*.

## 1. The sum behind "faster myself"

> [!EXAMPLE] Example 9: Linh's weekly report
> **Data:** Linh's weekly report takes 50 minutes. Teaching Dat takes 3 sessions of 60 minutes. After that Linh needs only 10 minutes a week to review.
>
> **Sum:** 180 minutes in, 40 back each week, payback in 4.5 weeks. Over a year of 52 weeks: 52 × 40 - 180 = 1,900 minutes, almost 32 hours.
>
> **Conclusion:** this week doing it alone is indeed faster. From the fifth week on it is the slowest way. And Dat learns to read data.

Look back at the diary in Chapter 2: Linh spends 120 of 480 minutes, exactly 25% of the day, on calls that staff should take. The real reason is seldom speed; it is fear of mistakes, enjoying being needed, or lack of trust.

## 2. What to give, what to keep

- **Give:** repeated tasks, tasks others do better, tasks that help someone grow.
- **Keep:** praise, discipline, confidential matters, the team's direction and final accountability.

You can delegate authority but not final accountability. When Dat's report is wrong, Linh tells the director "checking it was my job".

## 3. Six things to say, five levels of autonomy

When delegating, state the **result** wanted, **why** it matters, **why you**, the **limits** (money, authority, taboos), the **deadline and checkpoints** and **where to ask** when stuck. Then choose the level of autonomy:

| Level | You say | Suits |
| :---: | :--- | :--- |
| 1 | "Do exactly as I show" | Dat in week one |
| 2 | "Look into it and report; I decide" | Dat in month two |
| 3 | "Propose, and act once I agree" | Khai |
| 4 | "Go ahead and tell me afterward" | Thu |
| 5 | "It is all yours" | Hanh, for training newcomers |

> [!TIP] Ask instead of taking it back
> When a delegated task comes back, ask: "What have you tried, and which way do you lean?" The task stays with them and you contribute thinking.

> [!WARNING] A common mistake
> Delegating and vanishing until the deadline is abandonment. Asking every hour means you never delegated. Checkpoints agreed in advance avoid both.

> Source: delegation principles are common knowledge; the example continues the time diary of Chapter 2 with assumed figures.`,Ie="Four parts of a message",Se="Teaching time divided by time saved each week.",We="Belief that asking, admitting mistakes or disagreeing brings no humiliation.",Ee='"You are irresponsible"',ze='"You started 20 minutes late on Monday and Wednesday"',je='"You do not respect colleagues"',Ne="Meet in private, explain why, then send a written development plan",De="Post the list of those chosen in the group",Pe="Ask a close colleague to pass it on",Oe="Under the Labour Code, which is banned?",Re="Do not delegate, teaching takes too long",Fe="Payback in 30 weeks",Me="Each week returns 70 - 10 = 60 minutes; 300 / 60 = 5 weeks.",He="A team rates: context 4.0; mission 3.9; talent 3.8; norms 2.0; morale 2.2. By the Rocket model, what comes first?",Ve="Hire more people",Ge="Why did over a third of feedback in the meta-analysis lower performance?",Be="Because it draws attention to the person instead of the task",Ke="Nobody gets hard tasks",Xe="Everybody always agrees",Ye=`> Lesson question: **if you cannot see your staff, how do you know they are working?**

After this lesson, you can use evidence to discuss hybrid work, set agreements for a remote team and lead responsible use of AI *(CLO2, CLO3, CLO4)*.

## 1. A very neat trial

In 2021 and 2022 the travel company Trip.com split **1,612 employees** at random into two groups for six months: one worked from home on Wednesday and Friday, the other came in all week. The results appeared in Nature in 2024:

- Quit rates fell from 7.20% to 4.80%, or by **one third**. Among women from 9.2% to 4.2%.
- Performance reviews and promotion: **no** difference found.
- Before the trial managers expected productivity to fall by 2.6%; afterward they put it at a rise of 1.0%.

Read it with care: this is two days a week, with graduate staff, in one company. It says nothing about fully remote work, and a plumber cannot work from his own home.

> [!EXAMPLE] Example 6: A small trial in CS2
> **Data:** Linh proposes that the 12 take turns working from home 2 days a week for 8 weeks. If leaving fell by one third as at Trip.com, 5 leavers a year would become about 3.3.
>
> **Sum:** 5 × 2 / 3 = 3.33; 1.67 fewer × 24 = VND 40 million a year.
>
> **Conclusion:** that is a guess borrowed from elsewhere, so test it. Measure before and after: first-call resolution, satisfaction, hours of helping one another. A team of 12 is too small for firm conclusions about leaving.

## 2. Five agreements for teams apart

1. **Measure results**, not the green light in the app.
2. **Shared hours:** 10 a.m. to 3 p.m. everybody can be reached; outside them no instant reply is demanded.
3. **Write it down:** every decision has one place to look.
4. **In-person days** are for what needs them: teaching, debating, lunch.
5. **Equal chances:** those far away are not forgotten when good tasks and promotions are given.

## 3. When AI joins the team

Gallup's survey in the United States (published August 2026) finds that 53% of employees use AI at work at least a few times a year, 16% daily, and only 26% say their organization has a clear plan. Those whose manager strongly supports it are 1.7 times as likely to use AI often. The tools are the same; the difference is the manager.

Linh's three rules: (1) AI drafts, and the person **answerable** presses send; (2) **no** customer names, phone numbers or addresses in tools the company has not approved; (3) no use of AI to **score or discipline** people without human review and the employee's right to explain.

> [!TIP] A 10-minute "one trick" session
> Each week one person shows one thing AI helped with and one time it was wrong. The "wrong" part matters as much as the other.

> [!WARNING] A common mistake
> Installing screen-capture software to "manage remotely". You will learn whether the mouse moves and lose the trust of good people. Monitoring staff also touches personal data rules.

## Exercises and self-check

1. Take a recent mistake in your group and draw two columns: person, situation.
2. 60 late tasks: 33 waited on another team, 18 lacked know-how, 9 forgotten. Compute shares and say where Linh should clear the path first.
3. Use the four questions to choose how to decide "which topic our group will present".

> [!NOTE] Answers
> Question 1: if the situation column has fewer than three lines, ask those involved. Question 2: 55%, 30%, 15%; first agree deadlines with the other team, then teach the procedure. Question 3: it matters, needs acceptance, shares the goal of a good mark and has time, so decide together.

> Source: [Bloom, Han, Liang (2024), Nature](https://pmc.ncbi.nlm.nih.gov/articles/PMC11208135/); [Gallup, AI at work](https://www.gallup.com/699797/indicator-artificial-intelligence.aspx); CS2's figures are assumed. The syllabus has no lesson on remote work and AI, so this one was added.`,Qe="Task, organization, culture, environment.",Ue="Where does the real culture show?",Je="Evidence on Hersey and Blanchard",_e="Does the quality of the decision matter?",$e="The Trip.com trial",Ze="Company rules",et="Individual sales are what matters",tt="When words and rewards disagree, people believe the rewards.",nt="A new leader is distrusted, the task is messy and power is weak. By Fiedler, which style fits better?",ot="At both ends, very favorable and very hard, task-oriented leaders fit; in between, relations-oriented ones.",st="An employee is skilled and confident at task A but new to task B. What should the leader do?",at="Delegate both, since this is a strong employee",it="Direct both closely to be fair",rt="Delegate task A and give clear direction on task B",ht="80 late orders: 48 from system crashes, 20 from short staffing, 12 from carelessness. By path-goal theory, what comes first?",lt="Which conclusion fits the evidence on Hersey and Blanchard's model?",dt="It is refuted and useless",ct="Mixed, better when leader and staff rate alike",ut="Which statement goes beyond the evidence of the Trip.com trial?",mt="Two days at home a week went with fewer quits",pt="Performance reviews did not clearly differ",ft="Women's quits fell more than average",gt="The trial covered only two days a week, in one company, for one kind of work.",wt="Minutes of green light in the app",yt="Speed of replies at night",bt=`> **AI use level: AI-0 (no AI while presenting and answering questions).** While preparing, your group may use AI to check spelling and suggest a structure, but every number and citation must be looked up again by you. The last slide states what AI helped with.

## Requirements

A 15-minute group talk in week 9 plus 10 minutes of questions: **analyze how one real person leads**, as recorded in the press, books or public reports *(CLO1, CLO2, CLO3)*. Choose someone in business, sport, education or community work, with at least one source independent of that person.

1. **Situation (3 minutes):** the four layers of Lesson 6.1 and one specific hard moment.
2. **Behavior (5 minutes):** what the person did. Use at most two models from the course to explain it.
3. **Results (3 minutes):** measured by what, compared with when, and could something else explain them?
4. **What was wrong (2 minutes):** one weakness or ethical question, with a source.
5. **Usable lesson (2 minutes):** one thing Linh at Tidy Home should try and one not to copy, with reasons.

Every member speaks. While listening to others, each group prepares one question about evidence.

> [!TIP] Open with the hard moment
> Skip the biography. Start where the person had to choose and let the class guess what they did.

> [!WARNING] A song of praise
> Use only the person's own site and you will have an advertisement. Successful people telling their story tend to forget luck and those who helped.`,kt="Transformational 0.44; contingent reward 0.39; laissez-faire -0.37.",vt="Checking costs against the budget",At="5 × 4 × 0 = 0: people dislike the present and see the goal but do not know where to begin.",Tt='"Every customer question has always come through me." Which loss does this fear?',xt="Answering with a new role of real worth works better than arguing about technique.",Lt="Change it to 60% to be safe",Ct="Write it without a source",qt="Drop it, or state that research found no reliable evidence for it",It="Hughes (2011) traced the usual sources and found no valid empirical evidence.",St="Which is a warning sign of charisma's dark side?",Wt="The leader tells true stories about customers",Et="Anyone who asks is treated as a traitor",zt="Healthy charisma strengthens followers and welcomes checking.",jt="The figures are 0.44, 0.39 and -0.37. These are correlations and do not prove cause.",Nt="Team X rises from 50% to 68% after a change; team Y changes nothing and rises from 52% to 57%. What is the most reasonable estimate of the effect?",Dt="Exactly 18 percentage points",Pt="Staff will ask for a raise",Ot="The vision is too clear",Rt="Five balanced parts with clear links.",Ft="Plan, budget, report",Mt="Vision, slogan, speech",Ht="Where does referent power come from?",Vt="Which stage of a group usually brings quarrels over roles and authority?",Gt="Final accountability for the result",Bt="Redoing the work from scratch",Kt="Which factor came first in Google's study of 180 teams?",Xt="Team size",Yt="Hiring faster is all that is needed",Qt="A skilled employee feels treated unfairly, working twice the night shifts for equal pay. What comes first?",Ut="Praise them before the team",Jt="Wait until urgent work ends",_t="Send newcomers documents to read alone",$t='"Do the report as soon as possible, no mistakes"',Zt="Give as much feedback as possible",en="Speak about the concrete task and check the effect",tn="VND 72 million",nn="The average is 20 × 15% = 3 people. The extra 3 × 24 = VND 72 million.",on="Make the meeting longer",sn="Vote by raised hands at the start",an="A manager fines VND 100 thousand per late arrival and collects 1.8 million in a month. Which judgment is right?",rn="Against the Labour Code, and 18 late arrivals call for finding a common cause",hn="A change plan has a clear vision and concrete first steps, but staff feel the present is fine. What comes first?",ln="A survey finds that 8.2% leave among staff who rate leadership high and 29.8% among those who rate it low. Which conclusion is soundest?",dn="Raise the score and nobody will leave",cn="The survey is useless since it proves nothing",un="VNEconomics Editorial Board",mn="Welcome to The Art of Leadership (079769)!",pn={"2gmismdof6r":`## 1. What will this course help you do?

After the course you can **read a leadership situation, measure results with data, choose how to lead each person, say hard things well and write a 90-day plan for a team**. You need no title: your project group is your first team.

The course follows the syllabus **The Art of Leadership (079769)** of the Digital Economics program, 3 credits, **150 hours**: 45 hours of class theory and 105 of self-study over 9 weeks. The syllabus asks for no earlier course.

**Books in the syllabus:**

- Nguyen Huu Lam (2014), *The Art of Leadership* (in Vietnamese), Labor and Social Publishing House, Ha Noi (main textbook).
- Koontz, Weihrich and Cannice (2020), *Essentials of Management: An International, Innovation, and Leadership Perspective*, McGraw-Hill Education (India).
- Hughes, Ginnett and Curphy (2019), *Leadership: Enhancing the Lessons of Experience*, McGraw-Hill Education.
- Pham Duy Hieu (2021), *I Want to Become a Leader* (in Vietnamese), Industry and Trade Publishing House, Ha Noi.
- Nguyen Manh Hung (2019), *Qualities and Skills of Business Leadership* (in Vietnamese), Social Sciences Publishing House, Ha Noi.

The lessons, examples and questions here were **written by our editors** from common knowledge and public sources named in each lesson, and do not copy the books. Where they differ, follow your textbook and lecturer.

**Added to the syllabus:** its weekly plan gives Chapters 2 and 3 the same content, and its outcomes ask for negotiation, conflict resolution and group decisions without lessons on them. So Chapter 2 here covers qualities and behavior and Chapter 3 power and influence; lessons are added on negotiation, conflict, group decisions, remote teams and AI, discipline under the Labour Code and the 90-day plan; and a survey file of 96 people is provided for practice. Laws and figures were checked up to 28 December 2026 and keep changing, so look them up again before use.

## 2. How should you study each lesson?

1. **Answer the lesson question** in one minute, before you look at anything else.
2. **Watch the video** and note one new thing and one thing to check. The videos come from outside channels, some of them in English.
3. **Read the lesson and try one small thing** with real people that week: a question, a piece of feedback, a five-second silence.
4. **Use the flashcards** right after the lesson, then after one day and after four days.
5. **Take the quiz.** Below 70%, read the explanations and try again.

**9 weeks:** Chapters 1 to 4 take one week each; Chapter 5 weeks 5 and 6; Chapter 6 week 7; Chapter 7 week 8; week 9 is for presentations, the essay and the final practice test. The first three weeks take 20 hours each and the rest 15, as in the syllabus.

## 3. Assessment

| Component in the syllabus | Weight | On this platform |
| :--- | :---: | :--- |
| Group work | 30% | Assignment 1 |
| Group presentation | 20% | Assignment 2 |
| Final essay (group) | 50% | Assignment 3 |

Your total **on this platform** has three parts: assignments 60%, quizzes 20% and lesson completion 20%. If you take this course at the university, your lecturer decides the official grade. Under the syllabus, missing **more than 20%** of the classes bars you from the final assessment, and the pass mark is 4.0 out of 10. The open course certificate also needs at least 80% of the lessons and a score of 4.0.

## 4. Four rules for practice

- **Practice on yourself first.** Before using a model on others, rate yourself with it.
- **Speak of behavior, do not label.** The models here open conversations; they do not sort people.
- **Keep confidences.** Examples brought to class need changed names and consent.
- **State how sure you are.** Mark what was measured and what is a guess.`,"1fvcgfrimmx":`**Tidy Home** is a fictional company used throughout the course: an app for booking home cleaning and repairs, with 96 staff in 8 teams. The survey file was simulated by computer for practice and belongs to no real business or person.

## 1. The data file

Download [team_survey.csv](https://staging-store.vneconomics.com/assets/lead01/team_survey.csv): 96 rows, each the answers of one employee. Open it in any spreadsheet. It is used in Lessons 1.5, 4.3, 6.1 and topic 1 of Assignment 3.

## 2. Data dictionary

| Column | Meaning |
| :--- | :--- |
| staff_id | Staff code, not a real name |
| team | Team: CS1, CS2 (customer service), CLEAN1, CLEAN2 (cleaning), REPAIR1, REPAIR2 (repairs), SALES, BACK (back office) |
| tenure_months | Months in the company |
| clear_goals | "My goals are clear", 1 to 5 |
| useful_feedback | "The feedback I get is useful", 1 to 5 |
| feels_heard | "My opinions are heard", 1 to 5 |
| treated_fairly | "I am treated fairly", 1 to 5 |
| satisfaction | Job satisfaction, 1 to 5 |
| performance | Performance score, up to 100 |
| left_within_12m | Left within the next 12 months: 1 yes, 0 no |

The **leadership score** of a person is the mean of the four items clear_goals, useful_feedback, feels_heard, treated_fairly.

## 3. The known numbers

Check all your work and every AI answer against these tables.

| Team | Leadership | Satisfaction | Performance | Left |
| :--- | ---: | ---: | ---: | ---: |
| CS1 | 3.88 | 3.67 | 71.7 | 1 |
| CS2 | 2.75 | 2.33 | 70.2 | 5 |
| CLEAN1 | 3.50 | 3.83 | 70.3 | 3 |
| CLEAN2 | 3.10 | 3.25 | 69.2 | 2 |
| REPAIR1 | 3.67 | 3.50 | 74.2 | 2 |
| REPAIR2 | 2.98 | 3.00 | 67.5 | 3 |
| SALES | 3.35 | 3.33 | 69.2 | 1 |
| BACK | 3.79 | 3.50 | 68.7 | 1 |

| Group by leadership score | People | Left | Rate | Performance |
| :--- | ---: | ---: | ---: | ---: |
| 3.5 and above | 49 | 4 | 8.2% | 72.9 |
| Below 3.5 | 47 | 14 | 29.8% | 67.2 |
| **Whole company** | **96** | **18** | **18.8%** | **70.1** |

**Correlations:** satisfaction and performance 0.30; leadership score and satisfaction 0.52; leadership score and performance 0.24; leadership score and leaving -0.30. **Costs:** replacing one person VND 24 million; CS2 lost VND 120 million in a year.

## 4. Formula sheet

| Name | Formula | Lesson |
| :--- | :--- | :---: |
| Leaving rate | Leavers / team size | 1.4 |
| Excess cost of leaving | (Leavers - average level) × cost per replacement | 1.4 |
| Expected motivation | Can do × will get × worth | 4.2 |
| Pairs in a group | n × (n - 1) / 2 | 4.4 |
| Cost of a meeting | People × hours × hourly cost | 4.5 |
| Payback of delegating | Teaching minutes / minutes saved a week | 5.8 |
| Condition for change | D × V × F > R | 7.2 |
| Net effect of a change | Rise of the changed team - rise of the unchanged one | 7.5 |`,"11h51q3c9a7":'The page [Google re:Work](https://rework.withgoogle.com/intl/en/guides/understand-team-effectiveness) tells the story of Project Aristotle, a study of 180 teams in the company. As you read, look for three things: how they define an "effective team", how the five factors are ranked, and which factors showed no link. Then ask: do results at Google hold for your project group, and how could you check?',"20cbbxnz0gz":`> Lesson question: **can an employee with no title at all lead?**

After this lesson, you can tell leadership apart from a job title, define leadership as a process and point out three common myths *(CLO1)*.

## 1. Your companion through the course

**Tidy Home** is a fictional firm that takes bookings for home cleaning and repairs through an app. It has 96 staff in 8 teams of 12. **Linh**, 26, is the best customer service agent in team CS1. On Monday morning the director, **Phong**, calls her in and says: "From today you are in charge of team CS2."

Four members of CS2 will appear often: **Hanh**, long-serving and respected; **Dat**, new, eager but untrained; **Thu**, highly skilled and lately silent; **Khai**, quick and short-tempered. Every theory in the course will be tried on these four.

## 2. What is leadership?

The course uses this short definition: **leadership is the process of influencing a group of people to reach shared goals**. Four words to underline:

- **Process:** it unfolds over time and is neither a single moment nor an inborn quality.
- **Influence:** others change what they think or do, and do not just obey to get it over with.
- **Group:** without people who follow there is no leadership.
- **Shared goals:** using people for private gain is manipulation, not leadership.

Under this definition a **title** gives you the right to sign papers, while leadership is something others grant you every day. Hanh has no title, yet when the system goes down the whole team looks at Hanh first. That is informal leadership.

> [!EXAMPLE] Example 1: Who is leading in the rush hour?
> **Case:** Friday afternoon the app fails and 80 customers call within an hour. The former CS2 manager is in a meeting. Hanh pulls a chair to the middle of the room, puts three people on calls, two on messages, one on the line to the technicians; 45 minutes later every customer has an answer.
>
> **Analysis:** Hanh had influence, people who followed and a shared goal, though no authority to give orders. The person with the title was absent.
>
> **Conclusion:** asking "who is helping the group reach its goal?" finds the leader faster than asking "who is the boss?".

## 3. Three myths to drop

1. **"Leaders are born."** Personality plays a part, but the skills can be learned. Lesson 1.3 has the numbers.
2. **"Leadership is just common sense."** "Too many cooks spoil the broth" and "many hands make light work" are both common sense, and they contradict each other. Research tells us when each one holds.
3. **"You only learn leadership in the school of life."** Experience without reflection is just events going by. Theory gives you names for things you used to miss.

> [!TIP] Start leading today
> Pick a group you already belong to: a project team, a club, a part-time shift. This week do one thing that moves the group forward without being asked, and note how people react.

> [!WARNING] A common mistake
> Waiting for a title before learning to lead. Linh was given a team in one morning; whoever has not practiced must practice on 12 real people.

> Source: Tidy Home, Linh and all their numbers are assumed by our editors. The structure follows Chapter 1 of syllabus 079769; the definition is a common synthesis found in leadership textbooks.`,"14u736kbmyi":`> Lesson question: **Linh copies her old boss exactly, so why does the new team not respond?**

After this lesson, you can use the three-part frame to analyze a leadership case and ask the right questions about each part *(CLO1, CLO2)*.

## 1. Three parts, one outcome

The **interactional** frame sees leadership as the result of three parts meeting. Forget any one of them and the explanation goes wrong.

| Part | Questions to ask | In team CS2 |
| :--- | :--- | :--- |
| **Leader** | Personality, expertise, experience, how they got the post? | Linh is skilled, a first-time manager, appointed by the director |
| **Followers** | Expectations, skills, motivation, cohesion, trust? | Lost 5 colleagues in 12 months, wary of a new boss |
| **Situation** | Which task, how urgent, what resources, culture, outside pressure? | Peak season before Tet, new software, rising targets |

## 2. The interaction is what matters

- **Leader and followers:** Khai respects expertise, which helps Linh; Hanh had hoped for the promotion, which hurts her. One Linh, two relationships.
- **Leader and situation:** when the server is down, short orders are right; when planning the Tet roster, short orders cause trouble.
- **Followers and situation:** Dat needs step-by-step help with the new software yet is confident with customers of the same age.

Followers are not an audience. The one who dares to say "this will fail" in time saves the leader. That is why the frame treats a **good follower** as equal in importance to a good leader.

> [!EXAMPLE] Example 2: One morning meeting, two results
> **Case:** Linh's former boss in CS1 held a 10-minute meeting each morning and read out who had slipped up the day before. CS1 laughed and fixed it. Linh does exactly the same in CS2; on day three Thu asks to work remotely and Hanh sits with folded arms.
>
> **Analysis:** the leader's behavior is the same. The followers differ: CS1 has trusted its boss for three years; CS2 has just lost 5 people and hears its names as a hint of who goes next.
>
> **Conclusion:** before copying a practice, ask which conditions kept it alive.

> [!TIP] Draw three columns before you judge
> When you hear "that boss is bad" or "that employee is lazy", draw three columns for leader, follower and situation and write at least two points in each. Most blame on one person softens once the third column fills up.

> [!WARNING] A common mistake
> Crediting the leader with every result. The team wins and the boss is praised; the team loses and the boss is replaced, while the market, resources and the team itself were most of the story.

> Source: the leader, follower and situation frame is shared across the field and is the backbone of the syllabus reference book by Hughes, Ginnett and Curphy; the examples are our own.`,"1oxgu575oap":`> Lesson question: **why do some people work ten years yet have one year of experience repeated ten times?**

After this lesson, you can apply the action, observation, reflection cycle to an event of your own and cite evidence on leadership training *(CLO1, CLO4)*.

## 1. A spiral of three steps

1. **Action:** you do something that may succeed or fail.
2. **Observation:** what happened, how people reacted, what the numbers say.
3. **Reflection:** why it happened and what to change next time.

Next time you start from a higher point, so the picture is a rising spiral and not a circle. Most of us do step one all day, rush step two and skip step three entirely.

## 2. Biased seeing: the enemy of observation

When others fail we tend to blame character ("Dat is careless"). When we fail we blame circumstances ("it was so busy that day"). Psychology calls this **attribution error**. For a leader it is costly: we scold a person while the broken thing is the process.

The cure: for every mistake by someone else, write **two reasons in the circumstances** before you may write one reason in their character.

## 3. Does training work?

Yes, when done well. A 2017 meta-analysis pooled **335 independent samples** of leadership training and measured four levels of outcome. The figures below are effect sizes; about 0.5 is seen as medium and 0.8 as large:

| Level | What it asks | Effect |
| :--- | :--- | :---: |
| Reaction | Did learners like it | 0.63 |
| Learning | Do they know more | 0.73 |
| Transfer | Do they act differently at work | 0.82 |
| Results | Is the organization better off | 0.72 |

What made training work better: checking needs first, giving **feedback**, using several methods and above all **practice**, and spreading sessions out instead of cramming one day. That is why this course is split into weeks with exercises at the end of each chapter.

> [!EXAMPLE] Example 3: Linh's five-minute journal
> **Action:** read out names of those who slipped up, three mornings in a row.
>
> **Observation:** 6 people spoke on day 1, 3 on day 2, 1 on day 3. Errors did not fall.
>
> **Reflection:** I thought I was reminding; they heard a threat. Next week: name the error without the person, ask "what is missing in the process?" and see those who need help in private.
>
> **Conclusion:** the number of speakers fell to 1/6 in three days. Without notes Linh would only remember that "the meetings were fine".

> [!TIP] Three questions before going home
> What did I intend today? What happened differently? What one thing will I change tomorrow? Write by hand, five minutes at most, for all nine weeks of the course.

> [!WARNING] A common mistake
> Judging training by satisfaction forms and stopping there. Liking the class does not mean people act differently on Monday morning.

> Source: abstract of [Lacerenza et al. (2017)](https://academicnewsletter.sufe.edu.cn/info/370233), Journal of Applied Psychology; only the abstract was read.`,"10s3yap1vg5":`> Lesson question: **team CS2 met its targets, so was the former manager a good leader?**

After this lesson, you can choose measures of leadership, compute the cost of turnover and weigh each source of evidence *(CLO1)*.

## 1. Four sources of evidence

| Source | Example | Weakness |
| :--- | :--- | :--- |
| Team results | Sales, resolution rate, quality | Mixed with market, resources, luck |
| Followers' views | Survey on clear goals, fairness, being heard | Colored by general liking |
| Who stays or leaves | Turnover, transfer requests, absence | Arrives late |
| Views of bosses and peers | 360-degree feedback | Politeness, retaliation if names leak |

One source fools us easily. Three pointing the same way deserve trust.

## 2. Turnover in money

> [!EXAMPLE] Example 4: What did CS2's "on target" cost?
> **Data:** in 12 months 18 of 96 staff left the firm; in CS2 alone 5 of 12 left. Replacing one person costs about VND 24 million: 4 for hiring, 8 for training, 12 for lost output while learning. The performance score is 70.2 in CS2 and 70.1 for the firm.
>
> **Sum:** the firm: 18 / 96 = 18.8%; CS2: 5 / 12 = 41.7%. Cost in CS2: 5 × 24 = VND 120 million. At the firm's average rate CS2 would lose about 2.25 people, or VND 54 million. The excess is VND 66 million.
>
> **Conclusion:** performance equals the average, yet people leave at more than twice the rate. This month's target is being paid with next month's people.

## 3. Engagement: Vietnam and the world

Gallup asks workers everywhere whether they are involved in and enthusiastic about their work. The report published in April 2026 says:

| Measure | Vietnam | Southeast Asia | World |
| :--- | :---: | :---: | :---: |
| Engaged at work | 9% | 25% | 20% |
| A lot of stress the day before | 13% | 25% | 40% |
| Say it is a good time to find a job | 78% | 64% | 52% |

The figures for Vietnam are three-year averages, 2023 to 2025. Read the table as a whole: staff feel little stress, find other jobs easily, and few are engaged. In such a setting a poor manager loses people fast.

> [!NOTE] Vietnam perspective
> The 9% figure deserves thought but does not mean Vietnamese people are lazy. The survey counts someone as "engaged" only when many answers are very high, and habits of modest answering differ by country. Comparing Vietnam with its own past is safer than comparing countries.

## 4. 360-degree feedback

Your boss, peers, staff and you yourself rate the same questions. The value lies in the **gap** between your own rating and that of others. Honesty needs three conditions: real anonymity (at least 4 raters per group), use for development and not for pay, and a conversation after the results.

> [!TIP] Measure early, measure little
> Four questions a month are enough: I know my goals; I get useful feedback; my views are heard; I am treated fairly. A drop two months in a row is an alarm, long before any resignation letter.

> [!WARNING] A common mistake
> Looking only at the monthly target. A manager who squeezes the team dry enjoys a few good quarters, and the successor gets the bill.

> Source: [Gallup, Vietnam data page](https://www.gallup.com/workplace/707642/state-global-workplace-vietnam-country-level-data.aspx) and the [2026 report](https://www.gallup.com/file/workplace/712607/SOGW_Global-Press-Release-2026-04.pdf). The replacement cost is our own assumption.`,x3utnu2k5u:e,"26r2unwcpvl":"Leadership","1c70t7g5qwz":"The process of influencing a group of people to reach shared goals.",fmj6ng6juf:t,"11r2e7fcr37":"Having influence and followers without a title.","1w1481572yf":"The interactional frame",tvhe2lxf3j:n,"1jichymj5uu":"The spiral of learning from experience","1spgr55ghw2":"Action, observation, reflection, then action at a higher level.",t8rdwekj7c:o,pya7231s0p:s,t1hvtbv2oh:a,aidfhdgskw:i,lap2zos3zf:r,"9kij75tnos":"Boss, peers, staff and self rate the same questions.","22olejj2jco":"Halo effect","259xbvou2p6":"An overall impression pulls all detailed ratings up or down together.","11i3kh997ru":"By the course definition, what is leadership?","2ed823vd81h":"A title given by the organization","17dtugqjdxt":"A set of inborn traits",rys15i02e2:h,"1uwo9sxk45u":"The right to reward and punish staff","1uwa92sptz4":"Influence, a group and shared goals decide it. One can hold a title or the power to reward and still have no followers.",a0cc43smus:l,"3fz2gvpvng":"Leader, followers, situation","1plhfc8kklj":"Goals, budget, deadline","1wgi8z1k9ww":"Vision, mission, values","11z9l0eadm":"Bosses, peers, staff","22072v97igw":"Leadership outcomes arise where these three meet; leave one out and the explanation is skewed.","20kldfobx3a":"A meeting style works in CS1 but fails in CS2. How does the three-part frame explain it?","1il9lsc0xpu":"The CS2 leader lacks inborn talent","14ns8w2ofrr":"The behavior is the same but followers and situation differ",p5ffyo7nfa:d,iou7joywbh:c,qqrk12937d:u,"1li5knr58o9":"A new employee enters an order wrongly. Which reaction avoids attribution error?","2acxmbpnfpg":"Record that this person is careless","3n0ka715dk":"Tell the team that newcomers are usually weak","531zlukucy":"Ignore it since everyone slips up","17buzf1ew68":"Ask whether the entry screen and training have confusing spots","1az69l3z97v":"Attribution error is rushing to blame character. Looking at circumstances first still lets you fix the mistake; ignoring it teaches nothing.","1wvmioujva1":"According to the 2017 meta-analysis, what makes leadership training work better?","3zhwtnk6yj":"Packing everything into one day","2ek30q8l7qm":"Lectures only, to save time","2cuslyu2ein":"Skipping the needs analysis","1qos46fqtmb":"Practice, feedback and spaced sessions","1juee87yf4b":"Needs analysis, feedback, several methods with practice and spaced sessions all go with stronger effects.","915ullrpwl":"A team of 15 loses 3 people in a year. Replacing each costs VND 20 million. What are the turnover rate and cost?","1qx66jk3dut":"15% and VND 45 million",bxw21c294h:m,"28ly0nsds32":"20% and VND 60 million","2fkmmcxsqud":"5% and VND 60 million","246zs2o8lh9":"3 / 15 = 20%, and 3 × 20 = VND 60 million. Multiplying by all 15 people counts replacements that never happened.","1y27lg7yk9p":"Team A hits 103% of target with 40% turnover. Team B hits 98% with 5%. Which judgment is most sensible?",smn4x9ie6h:p,lveg5rt0lu:f,"1e5ke1oonz7":"Manager B is better because few left","1qb439oozb4":"They are equal since it balances out","1d0d3hbql8k":"One measure fools us easily. Such a large gap in turnover must be costed and explained before ranking leaders.","2fbhnsqlr8b":"In a survey, people who rated their manager low left 3 times as often as those who rated high. Which statement is right?",tnrknzjw6e:g,"29nfxqz4ock":"The two go together; check shared causes such as shift work","1f6m3lh82nb":"The two are unrelated because it is only a survey","1ojh3imar3f":"All low-scoring managers must be replaced at once","6xvdlccqgx":"Correlation tells you where to look. A shared cause such as night shifts could produce both numbers.","1a3r5e2p7t8":`> Lesson question: **does a loud, confident person make a good boss?**

After this lesson, you can describe the Big Five and read correctly how strongly personality relates to leadership *(CLO1, CLO2)*.

## 1. From "great men" to the Big Five

In the early 20th century people believed leaders were special beings and searched for a list of their qualities. The lists grew and never agreed. Results became clearer once psychology gathered personality into **five broad traits**.

| Trait | High scorers | Link with leadership |
| :--- | :--- | :---: |
| Extraversion | Outgoing, active, likes to take the lead | 0.31 |
| Conscientiousness | Organized, dependable, finishes the job | 0.28 |
| Openness | Curious, likes new things | 0.24 |
| Agreeableness | Warm, cooperative | 0.08 |
| Neuroticism | Easily worried or upset | -0.24 |

The figures come from a 2002 meta-analysis pooling **222 correlations from 73 samples**. With all five traits together, the multiple correlation is 0.48.

## 2. Is 0.48 a lot or a little?

> [!EXAMPLE] Example 1: How much does personality explain?
> **Sum:** 0.48 squared is 0.23. So the five traits go with about 23% of the differences in leadership; the other 77% come from skills, the group, the situation and measurement error. Extraversion alone: 0.31 squared is 0.096, under 10%.
>
> **Analysis:** extraversion relates steadily to two things: being seen as a leader and leading effectively. Keep the two apart when you select people: a meeting room hears the talker long before it learns what that person can do.
>
> **Conclusion:** personality sets your starting point, not your destination.

The 0.08 for **agreeableness** is worth a thought. Agreeable people are liked, yet leading sometimes means saying "no", settling disputes, pointing out mistakes. Being liked and leading well are two different measures.

## 3. Linh is an introvert

Linh prefers a talk between two people to a podium. Instead of playing someone else, Linh uses her strengths and **designs around the weak spots**:

- Team meetings cut to 8 minutes, plus 12 private talks of 20 minutes every two weeks.
- Three key points written in advance, so there is no need to improvise.
- Khai, who likes to talk, is invited to run the morning warm-up.

The private talks take 12 × 20 = 240 minutes, or 4 hours every two weeks. We will check this investment again in Lesson 5.3.

> [!TIP] Put personality tests in their place
> Use them to understand yourself and talk with teammates, not to reject people. The 0.48 holds for large groups; for one individual the prediction is still often wrong.

> [!WARNING] A common mistake
> Picking the best talker in a group interview as team leader. You have measured 30 minutes of talking, not 12 months of leading.

> Source: abstract of [Judge, Bono, Ilies and Gerhardt (2002)](https://academicnewsletter.sufe.edu.cn/info/372622), Journal of Applied Psychology. The squared values are our own arithmetic.`,"2x9rllm7fo":`> Lesson question: **why is the smartest person in the room so often the hardest manager to work for?**

After this lesson, you can explain the roles of intelligence and emotional skill and recognize your own and others' emotions in a case *(CLO2, CLO4)*.

## 1. How far does intelligence help?

A 2004 meta-analysis pooled **151 independent samples** and found a correlation between intelligence and leadership of 0.21, or 0.27 after correction. It is there, but **lower than many assume**. Two plain reasons:

- **Under stress people think less well.** The same study found that the leader's stress changes how much intelligence helps.
- **A good idea left unsaid is useless.** Intelligence helps the team only when the leader makes clear what to do and others are willing to listen.

Intelligence is easier to use when split in three: **analytic** (solving problems), **creative** (finding new ways) and **practical** (knowing how things work here). Hanh is weak at spreadsheets but knows which customers calm down if called back before five. That is practical intelligence.

## 2. Four emotional skills

| Skill | Ask yourself | Sign it is missing |
| :--- | :--- | :--- |
| Notice your own emotion | Am I angry, worried or embarrassed right now? | Saying "I am perfectly fine" in a sharp voice |
| Manage it | Do I need 10 minutes before replying? | Messages sent at 23:00 and deleted in the morning |
| Read others' emotions | What do they say, and what does their body say? | Being surprised by a resignation |
| Use emotion in relationships | Does this person need a solution or a listener? | Giving advice before they finish |

"Emotional intelligence" is famous and also oversold. Treat it as **four skills you can train**, not as a magic score that decides 80% of success as some book covers claim.

> [!EXAMPLE] Example 2: Thu goes quiet
> **Case:** Thu, once the richest source of ideas, has said only "yes" for three weeks. Targets are still met. Linh could conclude "all is well".
>
> **Analysis:** the evidence is the change from Thu's own habit, not a comparison with others. Silence in a talkative person is a stronger signal than silence in a quiet one.
>
> **Conclusion:** Linh opens with what was observed: "For three weeks I have heard fewer ideas from you. Is there something I should know?" It passes no judgment and leaves the door open.

> [!TIP] Name the emotion
> Before a difficult talk write one sentence: "I feel ... because ...". Once named, the emotion loosens its grip on the wheel.

> [!WARNING] A common mistake
> Taking "emotional skill" to mean always being soft. Reading Khai's mood helps Linh choose the moment and the words; it does not excuse Khai from hearing hard things.

> Source: abstract of Judge, Colbert and Ilies (2004), Intelligence and Leadership, Journal of Applied Psychology, read through Consensus. The three kinds of intelligence follow Sternberg's familiar split; the emotional skills are common knowledge.`,"27rfl8o6l72":`> Lesson question: **what would you do if your boss said "just mark the customer as satisfied for me"?**

After this lesson, you can state the values that guide your decisions, spot self-justification and apply the four-question test to a hard case *(CLO2, CLO4)*.

## 1. Values are what you choose when it costs you

**Values** are lasting beliefs about what matters: fairness, honesty, safety, achievement, freedom, loyalty. Everyone claims to be honest. We learn a person's real values only when two good things **collide** and one must go.

Staff do not read the "core values" poster in the lobby. They watch who gets promoted, which faults are forgiven and what the boss does when nobody looks. **A leader's behavior is the most widely read rule book.**

## 2. How do decent people go wrong?

Few people wake up planning to cheat. They slide step by step on **justifications** that sound quite reasonable:

| Justification | Sounds like | Question to answer it |
| :--- | :--- | :--- |
| A noble purpose | "It is for the team" | Would the team agree if they knew? |
| Shifting responsibility | "The boss told me to" | Whose name is at the bottom? |
| Soft words | "Tidying up the numbers" | What is its plain name? |
| Comparing with worse | "That other firm does far worse" | What if nobody else did it? |

> [!EXAMPLE] Example 3: 120 customer forms
> **Case:** this month CS2 collected 120 forms with 96 satisfied, or 80%. The team bonus needs 85%. The sales lead suggests: "Drop 7 bad forms from difficult customers and you are there."
>
> **Sum:** 96 / 113 = 85.0%. The trick works arithmetically.
>
> **Analysis:** by its plain name this is deleting unfavorable data to collect a bonus. Those seven customers may all be pointing at the same fault, such as late technicians.
>
> **Conclusion:** Linh reports 80% with the three main causes. The team loses this month's bonus, and everyone learns that Linh's numbers are real.

## 3. The four-question test

1. **Is it legal?** If not, stop at once.
2. **Is it fair?** Stand where the person who loses most stands.
3. **Can it be public?** What if the whole firm reads this email tomorrow?
4. **Can it be repeated?** If everyone did it, what would this place become?

> [!NOTE] Vietnam perspective
> In a culture that prizes harmony, refusing a superior is hard. One way to keep both: "I want to help you hit the target. If this number is changed, it will be hard for you to explain later. Give me two days and I will call back the 24 unhappy customers." You refuse the **act**, not the **person**, and offer another road.

> [!TIP] Turn three values into behavior
> Do not write "respect". Write "I do not hold my phone while a team member is speaking". Values written as behavior can be checked by others.

> [!WARNING] A common mistake
> Treating ethics as a matter for big scandals. Most big wrongs begin with a small number that someone "kindly rounded up".

> Source: the justifications summarize Bandura's idea of moral disengagement, common knowledge; the case is invented.`,"4149quqkx1":`> Lesson question: **should a boss be strict or kind?**

After this lesson, you can separate the two dimensions of leader behavior, place someone on the managerial grid and choose which behavior to add *(CLO1, CLO2)*.

## 1. From "who they are" to "what they do"

Personality is hard to change; behavior can change this afternoon. From the late 1940s research groups at Ohio State University and the University of Michigan asked thousands of employees what their bosses **do**, and both arrived at two dimensions:

- **Care for the task** (initiating structure): clear goals, assigned work, deadlines, quality checks.
- **Care for people** (consideration): listening, respect, help in hard times, attention to the person's life.

The key finding: these are **two independent axes**, not two ends of one ruler. A person can be high on both. So "strict or kind" is the wrong question.

## 2. What do the numbers say?

A 2004 meta-analysis pooled about 160 correlations for each dimension:

| Dimension | Overall link with leadership outcomes | Stronger for |
| :--- | :---: | :--- |
| Care for people | 0.48 | Satisfaction, motivation, ratings of the leader |
| Care for the task | 0.29 | Group and organization performance, by a little |

> [!EXAMPLE] Example 4: Reading the scores of two managers
> **Data:** in the survey file, team BACK rates its manager 4.00 on clear goals, 4.08 on feeling heard, but only 3.42 on useful feedback. CS2 gives 2.58, 3.17 and 2.83.
>
> **Analysis:** the BACK manager is high on both dimensions and lacks one habit, feedback. In CS2 the lowest of the three is clear goals, which belongs to the task dimension. This tired team needs more than sympathy; it needs to know what to do today.
>
> **Conclusion:** in the first week Linh writes each shift's goal on the whiteboard. Clarity is also a form of kindness.

## 3. The managerial grid

Blake and Mouton drew the two dimensions as a grid with each axis from 1 to 9. The first number is care for the task, the second care for people:

\`\`\`text
 people
   9 | 1,9 country club            9,9 team
     |
   5 |              5,5 middle
     |
   1 | 1,1 absent                  9,1 command
     +------------------------------------------
       1              5              9   task
\`\`\`

- **9,1 command:** the work is done and the people are drained.
- **1,9 country club:** pleasant and late.
- **1,1 absent:** a title with nobody behind it.
- **5,5 middle:** half of each; nobody complains, nobody is inspired.
- **9,9 team:** high goals, real care.

The authors held 9,9 to be best everywhere. Chapter 6 will argue back: at times the situation calls for leaning clearly to one side.

> [!TIP] Add, do not swap
> If you are strong on the task, add one small caring act a day, such as asking how someone is before handing out work. Do not try to become another person; the team will find it odd and grow suspicious.

> [!WARNING] A common mistake
> Thinking that care is weak and high demands are heartless. The numbers show both help; good leaders ask for much because they believe people can do it.

> Source: abstract of Judge, Piccolo and Ilies (2004), The Forgotten Ones, Journal of Applied Psychology, read through Consensus: 163 correlations for consideration, 159 for initiating structure. Team figures come from the simulated data.`,aml1xy1nm7:w,"20kckd177wp":"The Big Five","1qmjp5gdaqd":"Extraversion, conscientiousness, openness, agreeableness, neuroticism.","11econ8aqv3":"Practical intelligence","1wqutcrmrsc":"Knowing how things really work in this place.",skhxsnna0a:y,"16v3oiuimq2":"Lasting beliefs about what matters, revealed when two good things collide.",mh4fwj3hbz:b,"15xmy82vm0e":"Legal, fair, can be public, can be repeated.",pg6id47hm9:k,"1th2k8fgwea":"Clear goals, assigned work, deadlines, quality checks.","2efdvvkka77":"Care for people","18xwei9brx2":"Listening, respect, support; strongly linked with satisfaction.",folpgplh52:v,"1jmn65ubfnl":"Two axes from 1 to 9: task and people; 9,9 is the team style.","1o26fgvv5y8":"Democratic style",wptxvck6k1:A,"1v7xv64qbc7":"Which of the Big Five traits relates most strongly to leadership?","1tpirvhe63p":"Agreeableness",pvh5dfech9:T,"1xhi5sqv3s7":"Extraversion","196hzv3xeia":"Openness","1o6qeh5rtgs":"Extraversion reaches 0.31, the highest in the 2002 meta-analysis; agreeableness is only 0.08.","1scomphmb4q":"The multiple correlation between personality and leadership is 0.48. What does it mean?","1363p5w6c84":"Personality goes with about 23% of the differences; most comes from elsewhere",pmtfeozg52:x,"2cqveswdxun":"Personality decides almost everything","1hf15ilemtm":"Personality is irrelevant",mj7bm54fz9:L,"21gl46u9mke":"Thu, usually full of ideas, has been silent for three weeks but still meets targets. How should Linh begin?","22bre1thoq7":"Say that Thu has an attitude problem",xe94opsgi2:C,"2ajb2zrw48u":"Wait for the annual review","1rax9vt9r1k":"Ask someone else to find out","1s0f2bsj3mo":"An observation without judgment keeps the door open. Waiting or asking around usually comes too late.",xakk8kt3g3:q,o68ir445rk:I,oj7s3yjl3q:S,"1d1gclhuyzg":"Soft words",w04ciadjj7:W,"1l7mtqwjav6":"Others doing worse does not make our act right. The repeatability question exposes it.","1q9pp8ydidm":'Why is "strict or kind?" the wrong question?',gqq51lttm3:E,"1n9k6c2kxvi":"Because kind always wins hearts",qub7eue534:z,"2adbnigl4eo":"Because care for the task and care for people are independent axes","2dwy09lzrs9":"One person can be high on both at once; both relate to outcomes, at 0.29 and 0.48.","1lgn6h1juqu":"Smoke fills a warehouse with 10 staff inside. Which style fits the first two minutes?","2a3y3xjuu5g":"Democratic: ask for views on the exit route","1qd233zngdw":"Free rein: everyone knows what to do","13hbv9qgm2d":"Autocratic: short clear orders from one person",c8xa73kqzp:j,"955p3y6mxv":"Danger and lack of time call for clear orders. Consultation belongs earlier, when the plan is made.","5v557rb754":"A team has 150 forms, 120 satisfied. Someone proposes dropping 9 bad forms to reach 85%. Which judgment is right?","4fwnjp4azc":"The true rate is 80%; dropping forms destroys evidence and hides the cause","1ylv5irv7sz":"Do it, since the sum is right","23wn6efxrd4":"Do it if the whole team agrees","800439h9ag":"The true rate is 85%, as difficult customers do not count",bbhhw67x6a:N,"20vdi2q6ah2":"A manager's 480-minute day: doing staff work 180, firefighting 180, meetings 90, talking with the team 30. What should change first?",ybwh9d900t:D,"2a4g7vxufql":"Cut the staff work and move the time to coaching and talks",e3uejaz44r:P,"14z12fdda6p":"Cut meetings to zero","2f51pca6zcn":"Doing staff work takes 180 / 480 = 37.5% and keeps the team dependent. Coaching also reduces later fires.",qbmpskm5ox:O,"4z2n79qfa0":`> Lesson question: **the same request succeeds from one person and fails from another; why?**

After this lesson, you can name influence tactics, choose suitable ones for bosses, peers and staff, and draft a request *(CLO2, CLO3)*.

## 1. The toolbox

| Tactic | Sounds like | According to the data |
| :--- | :--- | :---: |
| Rational persuasion | "Three months of data show..." | good, most stable |
| Inspirational appeal | "We will be the first team to..." | good |
| Consultation | "Where would you start?" | good |
| Collaboration | "I will handle the data, you the calls" | good |
| Apprising | "This helps you toward shift lead" | good |
| Ingratiation | "Nobody writes as well as you" | good, if sincere |
| Exchange | "Swap this shift and I will return it" | unclear |
| Personal appeal | "Do me this one favor" | unclear |
| Legitimating | "Under rule 4" | unclear |
| Coalition | "Everyone has agreed" | unclear |
| Pressure | "Finish by tomorrow or else" | backfires |

The last column rests on a meta-analysis of **49 independent samples and 8,987 people**. The first six go with better outcomes for both the task and the relationship. Rational persuasion alone kept a stable effect under every condition examined. Pressure alone goes with **worse** outcomes.

## 2. Three responses you may get

**Commitment** (wants to do it), **compliance** (does just enough) and **resistance** (finds ways not to). Yukl's research found commitment more likely when the request is important and enjoyable, the requester is respected, and consultation, inspiration or strong reasoning is used **without** pressure.

> [!EXAMPLE] Example 2: Asking Hanh to learn the new software
> **Attempt 1:** "The firm requires it, you must finish this week." (rules and pressure). Hanh nods and keeps using a notebook.
>
> **Attempt 2:** "Each day the team loses about 70 minutes searching notebooks for customer history (reasoning). You know the customers best; what should the screen show first? (consultation). I will sit with you for two sessions (collaboration)."
>
> **Sum:** 70 minutes × 22 days = 1,540 minutes, or 25.7 hours a month.
>
> **Conclusion:** three gentle tactics together beat one heavy one. The number makes the reasoning stand; the question makes Hanh a co-author.

> [!TIP] Reason first, then switch
> One refusal is not failure; usually you do not yet know their worry. Ask "what bothers you most about this?" and only then choose the next tactic.

> [!WARNING] A common mistake
> Using pressure because it seems quick. You get compliance on the surface; ten minutes saved today cost weeks of checking.

> Source: abstracts of Lee et al. (2016), How do I get my way?, and Yukl et al. (1996), Antecedents of influence outcomes, read through Consensus.`,"20w58xnlxoq":`> Lesson question: **how do you get your boss to say yes without flattery?**

After this lesson, you can write a one-page proposal for a superior and check your own use of power *(CLO2, CLO3, CLO4)*.

## 1. See it from the boss's chair

Phong reads about 60 messages a day and answers for cash, big customers and permits. Your proposal wins when it **lightens** the reader's load. Before sending, answer three questions: what worries the boss most, does the boss prefer to read or to listen, and to whom must the boss explain it?

> [!EXAMPLE] Example 3: Linh's one-page proposal
> **Request:** a part-time trainer for 6 months at VND 9 million a month.
>
> **Why now:** CS2 lost 5 people in 12 months at a cost of VND 120 million; four of the five left within their first three months.
>
> **Sum:** cost 6 × 9 = VND 54 million. It breaks even by keeping 54 / 24 = 2.25 people, that is 3. Keeping 3 gives 3 × 24 - 54 = VND 18 million of gain.
>
> **Risk and way out:** review after 3 months; if departures do not fall, stop with VND 27 million spent.

Notice the order: **what needs approval** is on the first line, the reasons in the middle, the way out at the end. A way out makes "yes" easier because the decision can be undone.

## 2. When you have no authority

- **Keep small promises.** If you say 17:00, deliver at 17:00. Credibility is a chain of small promises kept.
- **Give before you ask.** Share data, make introductions, take the hard piece.
- **Credit the right person.** Say Thu's name when presenting the message Thu wrote. It costs nothing and wins an ally.
- **Report bad news early.** Early it is information; late it is an incident.

## 3. How does power spoil its holder?

Once in power we hear fewer blunt words and start to feel always right. Three early signs: people **laugh louder** at your jokes, **nobody objects** for three meetings in a row, and you begin to think that **rules are for others**. The cure is concrete too: give one person the task of objecting in each meeting, and say publicly each time someone changes your mind.

> [!TIP] Bring options, not only problems
> See your boss with two options and one recommendation. The choice is faster, and the boss learns how you think.

> [!WARNING] A common mistake
> Going over your boss's head to win once. You gain one signature and lose someone who could help you 50 other times. The exception is wrongdoing against the law, when another reporting channel is right.

> Source: written by our editors from common knowledge; all figures are assumed and link to Lesson 1.4.`,kruv9lkcfi:R,"1rkeknvlpdr":`> Lesson question: **is a team that never argues a healthy team?**

After this lesson, you can tell task conflict from personal conflict, choose among five ways of handling it and run a short mediation *(CLO3, CLO4)*.

## 1. Two kinds of conflict

- **Task conflict:** differing views on methods, priorities, numbers. In moderation it helps the team err less, provided people trust one another.
- **Personal conflict:** disliking a tone of voice, raking up the past, doubting motives. This kind almost always does harm.

The danger is that the first slides into the second with one sentence. "This number is wrong" is about the task; "you are always sloppy" is about the person.

## 2. Five ways to handle it

The Thomas and Kilmann model places each way on two axes: how firmly you hold your own goal and how far you cooperate with the other's goal.

| Way | Own goal | Cooperation | Use when |
| :--- | :---: | :---: | :--- |
| Competing | high | low | Safety, law, emergency |
| Accommodating | low | high | You are wrong, or it matters more to them |
| Avoiding | low | low | Trivial, or 24 hours are needed to cool down |
| Compromising | medium | medium | Out of time, equal strength |
| Collaborating | high | high | Both goals matter and there is time |

None is always right. Those with only one way use it for everything: habitual accommodators give in even when safety is at stake.

> [!EXAMPLE] Example 6: Khai and the CLEAN2 lead
> **Case:** Khai promises customers "the crew arrives in 30 minutes". The cleaning team needs 60. In 10 days 14 promises were missed. The two quarrel in a chat group of 96 people.
>
> **Analysis:** the root is the task: two different time figures. The chat group turned it into a matter of face, that is, personal.
>
> **Conclusion:** Linh takes the two out of the chat and into a room, with the list of 14 late orders in the middle of the table.

## 3. A 30-minute mediation script

1. **Open (3 minutes):** "The aim is that customers do not wait, not to find who is guilty. One speaks, the other does not interrupt."
2. **Each tells the story (5 minutes × 2):** what happened and how it affected the work.
3. **Restate each other (5 minutes):** each sums up the other's view until the other says "right".
4. **Find ways (8 minutes):** list at least three before choosing.
5. **Close (4 minutes):** who does what, from when, and the date to check.

The outcome: the standard message becomes "the crew arrives in 60 to 75 minutes", and the cleaning team tells Khai of any delay above 10 minutes. Two weeks later only 2 orders are late.

> [!TIP] Praise anywhere, criticize in private
> Pull a quarrel out of the chat within 10 minutes: "Please come to the small meeting room, I am there." With an audience nobody can admit a mistake.

> [!WARNING] A common mistake
> Taking silence for harmony. A team that never argues has often stopped believing that speaking up helps.

## Exercises and self-check

1. Draw a power map of a group you belong to: who holds which of the five sources?
2. A seller wants at least VND 18 million for a used computer; the buyer will pay at most 21 million. What is the zone? At 19, who gains more?
3. Rewrite "You are always late, I am fed up" as a sentence about the task.

> [!NOTE] Answers
> Question 1: a good map shows at least one person without a title who has expert or referent power. Question 2: from 18 to 21, a width of VND 3 million; at 19 the buyer gains VND 2 million and the seller VND 1 million. Question 3: for example "On three days this week you came in after 8:15 and the first customers had to wait. What is keeping you from arriving on time?"

> Source: the five ways follow the Thomas and Kilmann model, common knowledge; the case is invented.`,i2ycfecoty:F,"1k0vldfv3kv":"The capacity to make others change, even when unused.","1ryjamm4kuf":"Expert power","15tju8xl5np":"Others listen because you know the work.",q571yu12gr:M,"9mjsrn8q3c":"Others listen because they like and want to resemble you.","2bq8mozea91":"Consultation","1c4hret5isk":"Inviting others to help shape what is to be done.","2avkn4g8lzg":"The best option if no agreement is reached.",rx4ydjjxmb:H,"1eye5qap1xj":"The range between the lowest the seller accepts and the highest the buyer pays.","6ccqxhkuph":"Interest and position","19xe0avidke":"A position is the demand; an interest is the reason behind it.","1em6hakgfug":"Personal conflict","29nhha4yv0i":"Discord aimed at character or motives; almost always harmful.","13nk6hgsmtj":"Which two sources of power belong to the person, not the position?",n86wkzzp3n:V,"13mf8i795bb":"Coercive and legitimate","1cuqbj3ks7u":"Expert and referent","14uuywx06dl":"Reward and coercive","12nf4wbjniv":"Expertise and affection go with you when you change jobs; the other three stay with the chair.","1s7umvyqmla":"According to the meta-analysis of 49 samples, which tactic goes with worse outcomes?",iaqjt0xawy:G,azzwtttjma:B,"111oajz6mb6":"Inspirational appeal","26f6v8dpd82":"Pressure is the only tactic negatively related to outcomes; reasoning is the most stable.","2c4z7iqilvd":"Why should a new manager treat a respected employee as an ally?","1pwx7ldti0i":"Because that person will soon leave","20e7gle8yjy":"Because that referent power already exists, and recognizing it spares the team from picking sides","1weosm5tezq":"Because company rules require it","9lnh6ljf6u":"Because the manager then need not learn the work",zznsnckbuk:K,"8e8g0bdk8z":"Two employees both want Friday afternoon off. Which step follows interest-based negotiation?","15sifw6k61a":"Draw lots at once to be fair",fhojnichw1:X,"1onxrsnl5k4":"Make both work","2det0jlxh0x":"Ask each what the afternoon is needed for","2mu1pbwhv7":"Only the reasons reveal a third way, for example one needs the first two hours and the other the evening.","15odkfa24vo":"A seller accepts at least VND 250 thousand and a buyer pays at most VND 290 thousand per shirt, for 100 shirts. What is the zone worth in total?","16befefnw2d":"VND 29 million","1e7usrgyb07":"VND 25 million",x3eb9d3tua:Y,"1xy8r5blzkm":"VND 4 million","1lazwz4sod8":"(290 - 250) × 100 = VND 4,000 thousand, or 4 million. A zone exists because the highest payment exceeds the lowest acceptance.",dokoqz9tz1:Q,"12gboek9fd6":"1 person",u3fefdcv6i:U,"2floczrnufo":"2 people",o1lplwfvwi:J,"1z9dwfg1zc2":"36 / 24 = 1.5, so round up to 2; the gain is then 2 × 24 - 36 = VND 12 million.","1eyxv9z1uxc":"An electrician wants to skip cutting the power to save time. How should the team lead handle the disagreement?",h95xoibda5:_,"227eq366g4l":"Compromising: cut power to half the equipment","1qhitqr0gs7":"Accommodating: the electrician is the expert","1cwd38jqerh":"Avoiding: let the electrician decide","26see5fcf9p":"Safety of life cannot be split in half. Holding firm is right, with a respectful explanation.",j4bdvl8155:$,"24zu4lwoxqw":'"You are always sloppy"',jmejlx4abu:Z,wpdhjfw1wp:ee,"1i8d1oyd7ek":'"People in that team are unpleasant"',"116apnktt4d":"It concerns a number and a method, so it can be checked. The other three target people.","11s6vkyt9dm":`> Lesson question: **pay rose by 10% yet three months later people are still listless; why?**

After this lesson, you can use two need theories to diagnose why an employee lacks motivation, and know their limits *(CLO2, CLO5)*.

## 1. Three words to keep apart

- **Motivation:** what makes a person choose a task, put effort in and persist.
- **Satisfaction:** how much the person likes the job.
- **Performance:** the results of behavior against a goal.

The three can point three ways. Hanh is very satisfied with moderate performance. Thu performs highly with low satisfaction. Dat is full of motivation without results yet. A leader treats the wrong illness by calling all three "work spirit".

## 2. Maslow's needs

Maslow sorted needs into five groups: physical, safety, belonging, esteem and self-actualization. In work terms: a living wage, a stable contract, teammates, recognition, a chance to do what one is good at.

Use it as a **list of things to ask about**, not a ladder that must be climbed in order. Research does not support the idea that everyone finishes one level before needing the next: low-paid people still need respect, and many leave well-paid jobs for lack of it.

## 3. Herzberg's two factors

| Hygiene factors | Motivators |
| :--- | :--- |
| Pay, rules, working conditions, relations with the boss | Achievement, recognition, the work itself, responsibility, growth |
| Missing, people complain; present, they stop complaining | Present, people are energized |

Herzberg's best idea: **the end of dissatisfaction is not yet motivation**. Fixing the air conditioner stops complaints about heat and makes nobody love the job more. Note that the original results came from interviews with accountants and engineers in the United States in the 1950s, so the line between columns is not hard; where pay is still low, money drives people strongly.

> [!EXAMPLE] Example 1: Why is Thu listless after a raise?
> **Data:** Thu's pay rose 10%, from VND 12 to 13.2 million. Linh asks: "Last week, when did work feel most worthwhile?" After a long pause: "When I rewrote the message template. But that was two months ago."
>
> **Analysis:** money fixed the left column. What Thu lacks sits in the right one: work that uses real talent.
>
> **Conclusion:** let Thu design the complaint-handling scripts, with Thu's name on the first page. The cost: 6 hours a week.

> [!TIP] The stay interview
> Do not wait for the exit interview. Each quarter ask everyone three questions: what keeps you here; what could make you leave; what would you like to do more of?

> [!WARNING] A common mistake
> Guessing others' needs from your own. Linh enjoys public praise; at that moment Thu only wants to disappear.

> Source: Maslow and Herzberg are common knowledge in management textbooks; the example is invented.`,"80ccv08z7z":`> Lesson question: **a big bonus is offered and nobody tries harder; where is the fault?**

After this lesson, you can compute expected motivation, spot a sense of unfairness and write a goal that is clear and hard enough *(CLO2, CLO5)*.

## 1. Three questions before trying

Vroom's **expectancy** theory says people silently ask three questions: if I try, **can I do it**? If I do it, **will I get** something? Is that something **worth it** to me? The three multiply, so one zero makes the whole product zero.

> [!EXAMPLE] Example 2: VND 2 million for 60 calls a day
> **Data:** Linh asks three people and scores from 0 to 1. Dat: can do 0.2; will get 0.9; worth 1.0. Khai: 0.9; 0.9; 0.9. Hanh: 0.8; 0.3 (last year's promise was forgotten); 0.9.
>
> **Sum:** Dat 0.2 × 0.9 × 1.0 = 0.18. Khai 0.9 × 0.9 × 0.9 = 0.73. Hanh 0.8 × 0.3 × 0.9 = 0.22.
>
> **Conclusion:** a bigger bonus repairs only the third question, which is already high. Dat needs training; Hanh needs to see the old promise kept.

## 2. Fairness is a comparison

In Adams's **equity** theory people compare their ratio of "received to given" with that of others. If it looks unequal they rebalance: do less, ask for more, compare with someone else or leave. They compare **perceptions**. Two people with equal pay, one working twice the night shifts with nobody mentioning it, is enough for trouble.

Three kinds of fairness to protect: **outcome** (who gets what), **process** (which rules, was there a voice) and **treatment** (was it explained with respect). When not everyone can have what they want, the last two save you.

## 3. Good goals and three inner needs

Decades of work by Locke and Latham conclude that **specific, hard** goals bring better results than "do your best", provided people **accept** them, have the **ability** and get **feedback** along the way.

- Weak: "Please answer customers faster".
- Good: "By 31 January, 85% of messages are answered within 10 minutes; now 62%; reviewed every Friday".

What about lasting motivation? Deci and Ryan's **self-determination** theory names three inner needs: **autonomy** (a say in how to work), **competence** (seeing oneself improve) and **relatedness** (belonging). Money helps with simple, countable tasks; for creative ones look after these three first.

> [!TIP] Ask three questions before offering a bonus
> Do they believe they can? Do they believe I will keep my word? Do they really want this? Fix the one with the lowest score; it is often not the money.

> [!WARNING] A common mistake
> Setting a number and forgetting what it leaves out. Reward the count of calls and calls get shorter, and customers must call twice.

> Source: the theories of Vroom, Adams, Locke and Latham, Deci and Ryan are common knowledge; scores in the example are assumed for practice.`,"209z7bc8c99":`> Lesson question: **make staff happy and they will do well: true or false?**

After this lesson, you can explain the link between satisfaction and performance with data and group staff to choose actions *(CLO1, CLO2)*.

## 1. A modest real figure

A 2001 meta-analysis pooled **312 samples with 54,417 people** and estimated the correlation between overall satisfaction and performance at **0.30**. A link, a moderate one. The direction of cause is not settled: happy so productive, productive so happy, or both thanks to interesting work and a fair boss.

The Tidy Home data also give 0.30. See what that looks like in real life:

> [!EXAMPLE] Example 3: High and low satisfaction
> **Data:** 40 people rate satisfaction 4 or more; 30 of them reach a performance score of 70. 20 people rate it 2 or less; 9 of them reach 70.
>
> **Sum:** 30 / 40 = 75% and 9 / 20 = 45%, a gap of 30 percentage points.
>
> **Conclusion:** satisfaction raises the odds of doing well, yet 10 happy people are below 70 and 9 unhappy ones do well. Those nine are the ones you lose most easily.

## 2. Four groups, four actions

| | High performance | Low performance |
| :--- | :--- | :--- |
| **High satisfaction** | Keep the pace, give new challenges | Train, clarify the standard |
| **Low satisfaction** | Talk this week (Thu) | Find the cause: wrong role, lack of skill or a private matter? |

Look at CS2 as a whole: satisfaction 2.33, the lowest in the firm; performance 70.2, about average. A report with only the performance column would say "on target". It is the lower left corner of the table at the size of a whole team.

## 3. Low performance is not always low motivation

Performance needs four things. Fix the one that is missing:

1. **Clear expectations:** knowing what good looks like.
2. **Ability:** taught and practiced.
3. **Opportunity:** tools, time and authority.
4. **Motivation:** wanting to do it.

Ask in that order. A fiery speech does not help someone who still has no system password.

> [!NOTE] Vietnam perspective
> In the Gallup data of Lesson 1.4, 78% of workers in Vietnam say it is a good time to find a job while only 9% are engaged. Skilled, unhappy people do not argue; they update their resumes. So ask before they find an answer elsewhere.

> [!TIP] Color the four boxes each quarter
> Write each name into the four boxes, for your eyes only. If someone has moved and you do not know why, that is the first talk to schedule.

> [!WARNING] A common mistake
> Turning everything into parties and gifts. A short thrill does not replace clear goals, useful feedback and fair treatment.

> Source: abstract of [Judge, Thoresen, Bono and Patton (2001)](https://synapsesocial.com/papers/W2048923737), Psychological Bulletin; Tidy Home figures are computed from the simulated file.`,eozavgckol:te,"27ji98avzpu":`> Lesson question: **how can a room full of smart people nod together at a bad idea?**

After this lesson, you can decide when the group is needed, recognize groupthink and run a decision meeting *(CLO2, CLO3, CLO4)*.

## 1. Alone or with the group?

A group brings more information and stronger commitment, at the price of time and leaning on others. Three quick questions: does the quality of the decision matter; do I have enough information; must people follow willingly for it to work? Lesson 6.3 turns these into a decision table.

> [!EXAMPLE] Example 5: The price of a meeting
> **Data:** the whole team of 12 meets for 90 minutes to choose a survey form. Labor costs VND 75 thousand an hour on average.
>
> **Sum:** 12 × 1.5 = 18 person-hours; 18 × 75 = VND 1,350 thousand, or 1.35 million. If 3 people meet for 30 minutes: 1.5 person-hours, VND 112.5 thousand.
>
> **Conclusion:** small, reversible matters go to a small group. Save the whole team for matters that need the whole team's commitment.

## 2. Groupthink

Irving Janis used the word for groups so close-knit that they crave **agreement** more than being **right**. Signs:

- The leader speaks first and the meeting ends early.
- Doubters are told "do not be negative".
- Nobody asks "what if we are wrong?".
- The real opinions come out in the corridor afterward.

Four defenses: (1) the leader **speaks last**; (2) everyone **writes ideas down first**, before discussion; (3) appoint a rotating **devil's advocate**; (4) run a **"suppose it failed"** exercise: imagine the plan has failed in six months and have each person write three reasons.

## 3. A 45-minute decision meeting

| Minutes | Step | What the leader says |
| :---: | :--- | :--- |
| 5 | State the decision and who makes it | "Today we choose the Tet roster. I decide after hearing you." |
| 7 | Silent writing | "Everyone writes two options." |
| 13 | Round robin, no comments yet | "Dat first, me last." |
| 15 | Discussion and challenge | "Where would this fail?" |
| 5 | Decide, give the reason | "I choose option two because..." |

45 minutes in total. Silent writing puts quiet people such as Thu into the result; going from newest to longest-serving spares Dat from echoing Hanh.

> [!TIP] Name the type of decision first
> "I will consult and then decide" differs from "we decide together". Announce the wrong one and you gain opinions but lose trust.

> [!WARNING] A common mistake
> Asking for views after the decision is made. Staff notice quickly, and next time they will say nothing.

## Exercises and self-check

1. An employee scores: can do 0.5; will get 0.8; worth 0.9. Compute the expected motivation. Raising which score by 0.3 helps most?
2. How many pairs are in a group of 6? How many more with 2 extra people?
3. Attend a real meeting this week and mark how many of the four signs of groupthink appear.

> [!NOTE] Answers
> Question 1: 0.5 × 0.8 × 0.9 = 0.36. Raising the first to 0.8 gives 0.576, about 0.58, the largest gain because it is the lowest now (the other two can reach at most 1). Question 2: 15 pairs; 8 people have 28, so 13 more. Question 3: with two or more signs, propose silent writing for the next meeting.

> Source: Janis's groupthink and the nominal group technique are common knowledge. The course description mentions leading group decisions but the weekly plan has no lesson, so this one was added.`,"1qategko2az":"Hygiene factors","10bvrnbl8b9":"Pay, rules, conditions; missing they cause discontent, present they may not inspire.","1tmjv9ngxoq":"Expected motivation",u3pzydlisr:ne,jswe8b0og6:oe,"1lp29tuaau7":"People compare their ratio of received to given with that of others.","1sfqc76zqrt":"Three inner needs",au362uqxth:se,"1a0yjbtno06":"Satisfaction and performance","1w5j5wh3ob2":"Correlation about 0.30: a moderate link, direction of cause unsettled.","24ae6hfhx6l":"Pairs in a group of n",z7jl6i7et4:ae,"5yqol9p8bl":"Trying less when one's own contribution is blended in.",j4cjqryxpl:ie,"96qvx9q8tb":"A group craving agreement more than being right.","13gmwx2vju7":"According to Herzberg, which is a motivator?",i7bwukzebr:re,"7zqknl1e1c":"Clear leave rules","1vedrd6mlnr":"Responsibility and recognition","20zim17v9pg":"Pay on the right day","1s1ev56ix97":"The other three are hygiene factors: they end complaints without necessarily inspiring.","1qzdc5rkpz5":"An employee scores: can do 0.9; will get 0.1; worth 0.9. What comes first?",zwvg5n63f5:he,"29gdoq86ja3":"Send the person to more training",adxrhct0x9:le,"2g6zkribbbd":"Move the person to another job",cya47r22q6:de,"1u3qygc2djc":"Which goal is best written?","1fermj6es8y":'"Everybody do your best this month"',o0i9tgyogx:ce,"1lhemk3ure0":'"Never let an order be late again"',"73rtn8y2qi":'"Serve customers better than before"',"2ac649z48eg":"A good goal is specific, hard enough, dated and gives feedback. Nobody believes in never being late.","1hdfiewlvkl":"What does a correlation of about 0.30 between satisfaction and performance mean?",v693sx3eum:ue,e865hdlqbi:me,"111mtmp3eu3":"The two are unrelated",qys5fggb0:pe,"1xd6tir1d5o":"A correlation measures moving together; it is not a percentage and does not prove cause.",ts4g2shaz6:fe,m9hq1yucbl:ge,"1cpc5fcju9o":"From 10 to 20","6eloiq9sro":"From 25 to 100",pumitjsho7:we,"1z487dog353":"5 × 4 / 2 = 10 and 10 × 9 / 2 = 45. Twice the people, 4.5 times the links.","1qla6sezmg":"A team is in the storming stage. What should the leader do?","20shhdihsip":"Ban arguments until things calm down","149rymprn8b":"Step back and leave the team alone","1on9guyekn7":"Keep arguments on the task and teach how to disagree","1vdnjqf7r9v":"Replace all who argue","118dro0qngd":"Stepping back suits the performing stage. Banning arguments only turns conflict into silence.","2fuqmhu4qvs":"Which step helps against groupthink?",nnstehq80y:ye,"2b6wv11msv1":"The leader states a view first","1ic18d5ki3f":"Invite only like-minded people","29a66srw0v9":"End the meeting as fast as possible",osbs1r83nf:be,v2vlhh0vlx:ke,xoumbl5be2:ve,"1zzm06oyf00":"It costs VND 1.6 million for a small, reversible matter; let one person choose","1wz4jn43r7c":"It costs VND 800 thousand, still worth full attendance",dgxrqlzq1n:Ae,"1eiao30743m":"10 × 2 × 80 = VND 1,600 thousand. Use the whole group when much information or everyone's commitment is needed.","17jxr3j0xmq":`> **AI use level: AI-1 (AI-assisted).** Your group may use AI to go over concepts, suggest interview questions and check spelling. Meeting notes, comments on one another and lessons must be written by the group from what really happened. Never put other people's names or private matters into an AI tool. At the end state: which tools you used, for what, and what you checked and changed.

## Requirements

Groups of 4 to 6, from week 1 to week 9. The syllabus grades **group work** throughout the course, so this task turns your own group into a leadership laboratory *(CLO3, CLO4, CLO5)*:

1. **Week 1, group agreement:** goal, five rules, how you decide, what happens when someone is late (Lesson 4.4).
2. **Weeks 2 to 8, rotating lead:** one person leads each week, picks one skill to try in advance and then writes the four-line log (Lesson 5.1). Everyone leads at least once.
3. **Week 4, interview someone who really leads,** 20 to 30 minutes: a shift lead, a shop owner, a club president. Ask permission and change the name if they wish.
4. **Week 6, midpoint:** rate the group on the eight parts of the Rocket model (Lesson 5.9), choose the first weak part and work on it for two weeks.
5. **Week 9, feedback in the group:** each person receives from every member one thing to keep and one to try, by situation, behavior, effect (Lesson 5.6).

**What to submit:** a file of 6 to 8 pages with the group agreement, each lead's log, the interview summary, ratings before and after, and a table of contributions everyone has agreed to. Page counts are suggestions of the open course; at the university follow your lecturer.

> [!TIP] Write on the day of the meeting
> Logs written all at once in week 9 read alike. Four lines written right after the meeting carry real detail.

> [!WARNING] The free rider
> Do not wait for the final contribution table to speak up. Use the four steps of Lesson 5.4 at the second missed deadline and note what was agreed.`,"1183cvfshej":"Attitude and participation (CLO4)","1vjqkqzec5w":"On time, keeping the signed rules, respecting differences; everyone leads for at least one week.","13xlvjxlk4c":"Discussion skills (CLO3)",qrx6643osh:Te,"12n7u7q86ij":"Quality of ideas (CLO2, CLO5)",tly0ajign2:xe,"2funjgnwvop":`> Lesson question: **if you cannot arrange your own day, how can you arrange work for 12 people?**

After this lesson, you can use a log to learn from experience and rearrange time by importance *(CLO4)*.

## 1. Learn from what just happened

Chapter 1 said experience teaches only when we stop to look at it. The five-minute log at the end of the day has four lines:

1. **What** happened, in facts, without judgment.
2. What **I** did and thought at the time.
3. **Why** it turned out so, including the part played by the situation.
4. What I will try differently **next time**, and on which day.

The fourth line is the one most often left blank. Without it the log becomes a book of complaints.

## 2. Important and urgent

| | Urgent | Not urgent |
| :--- | :--- | :--- |
| **Important** | A customer's burst pipe: do it now | One-to-one talks, training newcomers: schedule first |
| **Less important** | Messages asking for a number: delegate or batch | Scrolling the group chat: drop |

Leadership lives mostly in the upper right box, the one that never reminds you. So it goes into the calendar first, and urgent things fill the rest.

> [!EXAMPLE] Example 1: Winning back 3 hours a week
> **Data:** Linh answers internal messages 18 times a day; each time, including recalling the interrupted task, takes 6 minutes.
>
> **Sum:** 18 × 6 = 108 minutes. Batched into 3 rounds of 24 minutes: 72 minutes. That saves 36 minutes a day, or 180 minutes, 3 hours, in a 5-day week.
>
> **Conclusion:** those 3 hours cover 9 one-to-one talks of 20 minutes. For emergencies the team agrees: call, do not message.

> [!TIP] Two protected blocks
> Each week book two 90-minute blocks when you are most alert, name the exact task and mute notifications. Anyone with an emergency has your number.

> [!WARNING] A common mistake
> Being proud of being busy. Busy counts hours spent, not results. Ask: if only one task could stay this week, which one?

> Source: the important and urgent matrix is a familiar time-management tool; Linh's figures are assumed.`,qdscv8mf8q:Le,"27mvrizcn97":`> Lesson question: **a team member says "I'm fine"; what do you ask next?**

After this lesson, you can practice active listening and run a 20-minute one-to-one *(CLO3, CLO4)*.

## 1. Three levels of listening

- **Listening to reply:** composing your own line while the other person talks.
- **Listening for meaning:** grasping the facts and the argument.
- **Listening for feeling:** noticing the unsaid, such as a falling tone or an avoided topic.

Four moves take you from level one to level three: stay **silent** long enough (count to five), ask **open questions** ("tell me more"), **restate** in your own words ("I take it the evening shift wears you out, is that right?") and **name the feeling** tentatively ("you sound disappointed").

## 2. The 20-minute one-to-one

| Minutes | Who talks | Content |
| :---: | :--- | :--- |
| 10 | The staff member | Whatever they want, in their order |
| 5 | The leader | Feedback, news, one recognition |
| 5 | Both | Who does what before the next talk |

> [!EXAMPLE] Example 3: Are 4 hours worth it?
> **Data:** 12 people, 20 minutes, every two weeks: 4 hours. Over 26 rounds a year that is 104 hours. Linh's hour costs VND 120 thousand. Replacing one leaver costs VND 24 million.
>
> **Sum:** 104 × 120 = VND 12,480 thousand, about 12.5 million.
>
> **Conclusion:** keeping one person every two years covers the cost. CS2 lost 5 in one year.

## 3. Thu speaks up

> [!EXAMPLE] Example 4: After five seconds of silence
> **Case:** Linh: "You have been quiet in meetings." Thu: "I'm fine." Linh stays silent for five seconds, then asks: "When did you last want to speak and hold back?" Thu tells: last month a suggestion of Thu's about the template met with a laugh, and Linh said nothing.
>
> **Analysis:** a question about one specific time is easier than "are you all right?". The cause turns out to be Linh's own silence.
>
> **Conclusion:** Linh gives thanks, owns the fault without excuses and promises one doable thing: to stop the laughter next time.

> [!TIP] Write the promise down in front of them
> Write what you promised at that moment and open the next talk with that line. Nothing says "I listened" more clearly.

> [!WARNING] A common mistake
> Solving too fast. Someone who has just told a sad story usually needs to be understood before being advised. Ask: "Shall I just listen or shall we look for a way together?"

> Source: active listening is common knowledge; the case is invented and continues Lesson 2.2.`,"28ik2pscjg3":`> Lesson question: **how do you say "no" and still work together tomorrow?**

After this lesson, you can state your needs and limits clearly and fairly, neither avoiding nor attacking *(CLO3, CLO4)*.

## 1. Three reactions

| | Avoidant | Aggressive | Assertive |
| :--- | :--- | :--- | :--- |
| Whose needs count | The other's | One's own | Both |
| When Khai is late | "Never mind" | "Do you despise us all?" | "You were late three times this week and Dat covered. From tomorrow I need you here at 8." |
| Consequence | Dat resents it, Khai stays late | Khai turns defensive | There is a standard to follow |

## 2. Four steps

1. **Fact:** what a camera would record. "Three times this week", not "always".
2. **Effect:** who is affected and how.
3. **Request:** a specific behavior with a time.
4. **Opening:** "Is there something I do not know?"

Step four makes the difference. Khai may be taking his mother to treatment each morning. The standard stays; the solution may change.

## 3. Refusing well

> [!EXAMPLE] Example 5: A request too many
> **Case:** director Phong wants CS2 to produce an extra weekly report, estimated at 6 hours. The team has 480 person-hours a week and uses 474.
>
> **Analysis:** accepting everything makes customers wait; a flat refusal hurts the relation. Linh says: "We can do it in the 6 hours left, and then the team has no spare time. If more comes, which task shall we drop?"
>
> **Conclusion:** hand your boss a choice with its price, not a complaint.

> [!NOTE] Vietnam perspective
> Where face and rank matter, assertive does not mean blunt in public. Speak in private, begin with what you value, keep the request unchanged. Soft in manner, firm in content.

> [!TIP] Rehearse the first sentence
> The opening line is the hardest. Write it, read it aloud three times, then knock. Linh, an introvert, does so before every hard talk.

> [!WARNING] A common mistake
> Apologizing too much for a fair request. "I'm sorry, I hate to ask, but if possible..." makes it sound optional.

> Source: assertiveness is common knowledge in skills training; the example is invented.`,h12tl4vm2p:Ce,"27po77bntek":`> Lesson question: **does giving feedback always make people better?**

After this lesson, you can write feedback focused on behavior and design a regular feedback system *(CLO3, CLO5)*.

## 1. A result that surprises many

The meta-analysis by Kluger and DeNisi pooled **607 measurements and 23,663 observations**. On average feedback improved results (by 0.41 standard deviation). Yet **over one third** of feedback interventions **decreased** performance. The authors' explanation: the more feedback draws attention to the **person** and away from the **task**, the weaker its effect.

- Toward the person: "You are careless", and also "You are so clever".
- Toward the task: "Three of ten orders lack the house number. Before sending, read the address back to the customer."

## 2. The three-part account

**Situation, behavior, effect**, then invite the other to speak. It serves for praise as well as criticism:

> [!EXAMPLE] Example 7: Khai, version one and version two
> **Version one:** "You are too hot-tempered; customers are scared".
>
> **Version two:** "In the 10:20 call this morning (situation), you interrupted the customer four times (behavior); the customer hung up and booked elsewhere (effect). What was on your mind?"
>
> **Conclusion:** Khai cannot swap his "temper" but can count interruptions. The next week he notes: from four down to one.

## 3. From a remark to a system

| Rhythm | Form | Standard |
| :--- | :--- | :--- |
| Same day | Small praise or correction | Under 2 minutes, close to the event |
| Two weeks | One-to-one | Two-way, with actions |
| Quarter | Goal review | No surprises |
| Half-year | Multi-source feedback on the leader | Anonymous, for growth only |

If a quarterly rating surprises an employee, something above it has broken. CS2 rates "useful feedback" at 2.83, the lowest in the firm; Linh starts with the first row.

> [!TIP] Ask for feedback before giving it
> "What did I do last week that made your job harder?" Ask, give thanks, do not argue, fix one thing. After three rounds your own feedback will be heard quite differently.

> [!WARNING] A common mistake
> Hiding criticism between two compliments. People either miss the middle or learn to distrust your praise. Say each separately.

> Source: abstract of [Kluger and DeNisi (1996)](https://cris.huji.ac.il/en/publications/the-effects-of-feedback-interventions-on-performance-a-historical/), Psychological Bulletin; the case is invented.`,"7cu9jj5k7u":`> Lesson question: **a fine of VND 100 thousand per late arrival: is that allowed?**

After this lesson, you can handle violations through a fair procedure and recognize penalties that break the Labour Code *(CLO4, CLO5)*.

## 1. Discipline is the last link in a long chain

Before any penalty, ask: did the person **know** the rule? **Could** they follow it? Are others treated **alike**? Were they **reminded**? If any answer is "no", what needs fixing is on the leader's side.

## 2. Five fair steps

1. **Find out** the facts, look at evidence, hear the people involved.
2. **Talk in private**, about behavior, using the four steps of Lesson 5.4.
3. **Agree** what must change, the help available and a review date.
4. **Follow up**, and acknowledge progress too.
5. **Act formally** if it persists, together with HR and by the legal procedure.

## 3. What does the law allow and forbid?

Under the 2019 Labour Code (Law No. 45/2019/QH14, consolidated text of December 2026):

- **Four forms** (Article 124): reprimand; delaying a pay rise by up to 6 months; demotion; dismissal.
- **Banned** (Article 127): harming honor or dignity; **fines or pay cuts** in place of discipline; discipline for things not in the rules, the contract or the law.
- **Procedure** (Article 122): the employer must prove fault; the workers' representative organization takes part; the worker may defend themselves; minutes are kept; one act, one form of discipline.
- **Time limit** (Article 123): 6 months; 12 months for violations on finance, property or secrets.
- **No discipline** while the worker is on sick leave, pregnant, on maternity leave or raising a child under 12 months.

> [!EXAMPLE] Example 8: The penalty list on the wall
> **Data:** CS2's former manager posted a list: 5 minutes late costs VND 100 thousand. November had 23 late arrivals.
>
> **Sum:** 23 × 100 = VND 2,300 thousand, or 2.3 million collected against the law.
>
> **Conclusion:** Linh takes the list down, asks HR to pay the money back and looks for the cause with the team: 15 of 23 cases fall on the 7 a.m. shift, before the parking lot opens. Opening it earlier solves 65% of the problem.

> [!TIP] Write it down the same day
> Date, time, facts, both sides' words, what was agreed. An honest record protects the employee and you.

> [!WARNING] A common mistake
> Naming the offender in the group chat as an example. It harms their dignity, and the team learns to hide mistakes.

> Source: [Labour Code, consolidated text](https://datafiles.chinhphu.vn/cpp/files/vbpq/2026/12/221-vbhn-vpqh.signed.pdf); this lesson is for study and does not replace legal advice. Some amendments take effect on 1 March 2027; check the latest text.`,en1ai9t69:qe,"1fqvl3qm8fy":`> Lesson question: **a weak team goes on a three-day beach outing: is that the right medicine?**

After this lesson, you can diagnose a team with eight components and choose what to fix first *(CLO2, CLO4)*.

## 1. Eight parts of the rocket

The Rocket model of Curphy and Hogan compares building a team to launching a rocket: some parts come first. Read the table from the top and stop at the first row where your team is weak.

| Part | Question |
| :--- | :--- |
| Context | Do we share one view of customers and outside challenges? |
| Mission | Why do we exist and what counts as winning? |
| Talent | Enough people, skills and clear roles? |
| Norms | How do we meet, decide and communicate? |
| Buy-in | Do people truly believe and act? |
| Power | Is there enough authority, money, tools? |
| Morale | Is there trust and plain talk? |
| Results | Are goals met and what is learned? |

Many start with "morale" because it is easy to see. Yet bad morale is often smoke; the fire is an unclear mission, overlapping roles or missing authority.

## 2. What Google found in 180 teams

Google's Project Aristotle studied 180 teams and concluded that **who** is on a team matters less than **how they work together**. Five factors in order: **psychological safety**, dependability, structure and clarity, meaning, impact. Team size, seniority, sitting together and extroversion showed **no** significant link, at least at Google.

**Psychological safety** is the belief that one can ask, admit mistakes and disagree without being humiliated. It does not mean lax: good teams have safety and high standards.

## 3. Diagnosing CS2

> [!EXAMPLE] Example 10: Beach trip or mission rewrite?
> **Data:** 12 people rate the eight parts from 1 to 5: context 3.4; mission 2.1; talent 3.2; norms 2.4; buy-in 2.8; power 3.0; morale 2.3; results 3.0. A three-day beach trip costs VND 36 million.
>
> **Analysis:** the first weak row from the top is mission (2.1), then norms (2.4). Asking six people "what does winning mean for CS2?" brings Linh six different answers.
>
> **Conclusion:** two 90-minute sessions to write the mission and five meeting rules cost 36 person-hours, about VND 2.7 million at 75 thousand an hour. Save the beach for celebrating the goal.

> [!TIP] Phrases that create safety
> "I have never done this before and will get some of it wrong; please tell me." Others dare only after the leader admits the chance of being wrong.

> [!WARNING] A common mistake
> Treating Google's study as a law. Those were engineering and sales teams of one rich company; your cleaning team may have a different first factor. Borrow the frame, then measure.

> Source: [Google re:Work](https://rework.withgoogle.com/intl/en/guides/understand-team-effectiveness); [Hogan Assessments](https://info.hoganassessments.com/blog/four-models-of-team-performance); CS2's scores are assumed.`,"2c22ug4ktd1":`> Lesson question: **your best person leaves because there was no room to grow; what could you have done?**

After this lesson, you can draw up an individual development plan, coach with questions and create conditions for staff to decide *(CLO4, CLO5)*.

## 1. A one-page development plan

A usable plan has five boxes: **strengths** to use more, **one** skill to grow, **real work** to practice on, **who helps** and **evidence** after 90 days. One skill a quarter. A plan with eight skills is a wish list.

## 2. Coaching with four questions

The GROW model helps you ask instead of tell:

| Step | Question |
| :--- | :--- |
| Goal | "What do you want from this talk?" |
| Reality | "How is it now? What have you tried?" |
| Options | "What else could work? And if cost were no issue?" |
| Will | "What will you do, when, and how can I help?" |

> [!EXAMPLE] Example 11: Hanh and the newcomers' class
> **Case:** Hanh was given the newcomers but only lectures, and Dat forgets. Linh asks along GROW. Hanh finds the way: "Let Dat make the calls while I listen and comment."
>
> **Sum:** newcomers used to need 8 weeks to handle 40 calls a day alone; now 5 weeks. Shorter by 3 weeks, or 37.5%.
>
> **Conclusion:** had Linh ordered it, Hanh might have gone through the motions. Having thought of it, Hanh defends it.

Asking suits people who already know something. For Dat on day one, simply show: asking a beginner "what do you think?" is polite neglect.

## 3. Empowerment needs four things

Empowerment is not a speech. People take initiative when they have **information** (they see the data), **ability** (they were trained), **clear authority** (how far they may decide) and **safety when wrong**. Linh lets each agent compensate up to VND 200 thousand without asking.

> [!EXAMPLE] Example 12: VND 200 thousand at one's own discretion
> **Data:** before: 60 complaints a month, each waiting 25 minutes for the manager. After: agents settle 45 themselves, paying VND 110 thousand on average.
>
> **Sum:** 45 × 110 = VND 4,950 thousand paid. 45 × 25 = 1,125 minutes of waiting removed, almost 19 hours for customers and for Linh.
>
> **Conclusion:** actual payments are almost half the limit. Trusted people tend to spend carefully; still, review the log monthly.

> [!TIP] Ask where they want to go
> "In two years what work would you like to do, even at another firm?" This honest question keeps people longer than hiding chances from them.

> [!WARNING] A common mistake
> Keeping good people for your own team. A manager who lets nobody rise will soon have nobody who wants to come.

## Exercises and self-check

1. Rewrite "You are so irresponsible" in three parts: situation, behavior, effect.
2. A task takes 90 minutes a week. Teaching someone takes 240 minutes, and then you review for 10 minutes a week. When is the payback?
3. Use GROW for a 15-minute talk with a group member, then ask: how many pieces of advice did I give?

> [!NOTE] Answers
> Question 1, one version: "On Tuesday morning (situation) you handed in the data 3 hours late without telling us (behavior), so the group presented an empty table (effect). What happened?" Question 2: 240 / 80 = 3 weeks. Question 3: aim for no more than one, and only when asked.

> Source: GROW and the conditions for empowerment are common knowledge; the figures are assumed.`,"1wfcmcm7jjk":"The four-line log","2439bvc8ipr":"What happened, what I did, why, what to try next time.",lw55k0xtg7:Ie,"271e8hty42z":"What, why, what I must do, by when.","1hcqbcqr60":"Assertive","1i7ddl85qdh":"Respects both sides' needs: fact, effect, request, opening.","1br03s7qhyz":"Kluger and DeNisi","1dfriov3vt":"Over a third of feedback lowers results; talk about the task.","18me19lysy":"Four forms of discipline","1q1cwmfqvpr":"Reprimand; delayed pay rise up to 6 months; demotion; dismissal.","2gl7xslkpcr":"Payback of delegation",u957a3dzn7:Se,"26ud6dmj0y9":"Psychological safety",o6qoigulwx:We,"4sm0wg4gou":"Goal, reality, options, will.","2987uqww867":"Which sentence describes behavior without judging character?",ke71y8u7w2:Ee,"1zw8j9ez84j":'"You are always late"',px9vlq3nbt:ze,her5cd44go:je,"1k36cvqzt0k":"A camera could record it. The other three are labels or exaggerations and invite argument.","1zjfutidljy":"An employee must be told that they did not get the shift-lead post. Which channel fits best?",ikng62qxsm:Ne,z58rb7err7:De,"14gjyuqwd67":"Send a short text at the end of the day",mvmz4qqpxi:Pe,"2dob0wf75tb":"Sensitive news needs faces and instant questions; the written part follows for reference.",ihk065x9pu:Oe,"28v5ttbn9sw":"A written reprimand","177go23c02v":"Cutting VND 200 thousand of pay for lateness","16rtsemys9i":"Keeping minutes of the discipline meeting","2cjzkfl5lat":"Delaying a pay rise by 3 months","1b06mbvre80":"Article 127 bans fines and pay cuts in place of discipline. Delaying a pay rise is allowed up to 6 months by due procedure.","10if7o7xfre":"A task takes 70 minutes a week. Teaching someone takes 300 minutes, then review takes 10 minutes a week. Which is right?",kmi575kvsc:Re,bw85whfksb:Fe,"19szh005wi4":"Payback in the first week","1vcf2syplqw":"Payback in 5 weeks, so delegate if the task will last longer",r4vyjjoaku:Me,wc15r2z1dq:He,"1zk8t5nl9kt":"Organize an outing to lift morale","2454u8r6jn7":"Rewrite the mission",a9u7s33uef:Ve,"1j12y2i9r41":"Agree how to meet, decide and communicate","5r7jfmtch7":"Norms are the first weak part when building from the base; low morale may only be a consequence.",r3him2ih4w:Ge,"1qo5ioh32i8":"Because feedback always comes too late","8v2eowgrd":"Because staff dislike praise",zae0ibdipe:Be,"19lpgi78rhp":"Because spoken feedback is worse than written","15zl963ejqw":"This is the authors' own explanation. Praise of talent can have the same effect.","9oe8bbqpx1":"What does psychological safety mean?","1o9imisf4ao":"Trusting that asking or admitting a mistake brings no humiliation",ou1xpogw56:Ke,p2tx9i5b3k:Xe,"2dq9rcsjofd":"Nobody is assessed","1w7222bfxjt":"Good teams have safety and high standards. Safety lets disagreement be voiced.","8v1i266h4u":"Each person has 400 working minutes, each task takes 8 minutes and 60 tasks arrive daily. The team is exhausted. Where should the leader begin?","2d1wvcnbtkl":"Open a lunchtime meditation class","1h3fgrgc54p":"Remove or shift about 10 tasks each, as the maximum is 50","19y4twxx47x":"Give a motivational talk each morning","1dj1wf50184":"Reward those who finish 60","58b5b92ot3":"400 / 8 = 50. When demands exceed resources, fix the load first; a reward only speeds up burnout.","2febxnjbi03":`> Lesson question: **a manager who shone elsewhere fails here: worse person or different place?**

After this lesson, you can analyze a situation in four layers and avoid blaming everything on personality *(CLO1, CLO2)*.

## 1. We see people, seldom situations

When others err we think of character; when we err we think of circumstances. A leader who carries this habit into the meeting room keeps replacing people while the fault stays. A balancing question: "If a capable person sat here, would the same thing happen?"

## 2. Four layers

| Layer | Look at | Example at Tidy Home |
| :--- | :--- | :--- |
| Task | Clear or vague, simple or complex, who depends on whom, are results visible | Cleaning shows at once; complaint work does not |
| Organization | Hierarchy, rules, authority, rewards | Team leads could not approve compensation |
| Culture | What everyone here takes for granted | "Those who talk a lot here make trouble" |
| Environment | Market, technology, law, season | Orders double in the week before Tet |

Culture is hardest to see because we are inside it. To see it, look at three things: **what is visible** (seating, slogans), **what people say matters** and **what is really rewarded**. When the last two disagree, staff believe the last.

> [!EXAMPLE] Example 1: Why do two repair teams differ?
> **Data:** REPAIR1 has a leadership score of 3.67 and performance 74.2. REPAIR2 has 2.98 and 67.5. Phong plans to replace REPAIR2's lead.
>
> **Analysis:** Linh asks more: REPAIR2 covers the suburbs and drives 58 km a shift on average, REPAIR1 22 km. The gap of 36 km at 24 km an hour means 1.5 hours of each shift on the road.
>
> **Conclusion:** replace the person and keep the map, and the newcomer will be just as worn out. Redraw the areas first, then judge the lead.

> [!TIP] A two-column table
> Before judging someone, split a page into "belongs to this person" and "belongs to the situation". At least three lines in each. If the right column is empty, you have not looked enough.

> [!EXAMPLE] Example 2: Words and rewards
> **Case:** the company wall says "Customers first". The bonus counts calls. Khai handles calls fastest, wins the bonus three months running and has the most repeat callers.
>
> **Conclusion:** Khai does exactly what the situation teaches. To change the behavior, change the measure: count problems solved on the first call.

> [!WARNING] A common mistake
> Swinging to the other extreme and blaming only circumstances. The four layers explain behavior; they do not cancel responsibility.

> Source: the two teams' scores come from the simulated file team_survey.csv; distances are extra assumptions.`,"24m414srhyz":`> Lesson question: **retrain the leader or put the leader in the right place?**

After this lesson, you can rate how favorable a situation is by Fiedler and choose behavior by path-goal theory *(CLO2)*.

## 1. Fiedler: match the person to the situation

Fiedler held that style is fairly stable: some lean to the **task**, some to **relations**. How favorable a situation is depends on three things, by weight: **relations** with staff good or poor, **task** clear or vague, **position power** strong or weak.

| Situation | Signs | Better fit |
| :--- | :--- | :--- |
| Very favorable | Trusted, clear task, enough power | Task-oriented |
| In between | Some good, some not | Relations-oriented |
| Very unfavorable | Distrusted, messy task, weak power | Task-oriented |

Why task-oriented when things are very hard? In a burning house someone must call out the exit. When things are favorable people are content and need only direction. In between, skill with relations opens the lock.

Studies support Fiedler in part, and his way of measuring style has been much disputed. What remains valuable is a bold idea: when a leader does not fit, you can **change the situation**, by clarifying the task or adding authority, instead of only changing the person.

## 2. Path-goal theory

Robert House saw it the other way: leaders **can change** behavior. Their job is to clear the path so staff see that "effort leads to results, results lead to something worthwhile", the three expectancy questions of Lesson 4.2. There are four kinds of behavior:

| Behavior | When staff | Example |
| :--- | :--- | :--- |
| Directive | Are new, the task is vague | Dat: give a step-by-step checklist |
| Supportive | Face dull or stressful work | Night shift: rotate, bring soup, check in |
| Participative | Are skilled and want a say | Thu: co-write the complaint scripts |
| Achievement-oriented | Are confident and like challenge | Khai: take on a first-call target |

> [!EXAMPLE] Example 3: Where is the block?
> **Data:** 40 complaints ran late this month. Linh sorts them: 22 waited for BACK to answer, 10 because staff did not know the procedure, 8 because staff forgot.
>
> **Sum:** 22 / 40 = 55%, 10 / 40 = 25%, 8 / 40 = 20%.
>
> **Conclusion:** over half the block is beyond the staff's reach. Clearing the path means Linh meets BACK's lead and agrees on answers within 4 hours. A talk on "responsibility" touches only 20%.

> [!TIP] The path-clearing question
> Every Monday ask the team: "What blocks you this week that only I can remove?" Then remove one before Friday.

> [!WARNING] A common mistake
> Giving step-by-step direction to experts. To Hanh a detailed checklist says "I do not trust you".

> Source: Fiedler's model and House's theory are common knowledge in leadership textbooks; the figures are assumed.`,"5izp5bzj1":`> Lesson question: **is treating everybody the same always fair?**

After this lesson, you can choose one of four styles by staff ability and willingness, choose the level of participation in decisions and know the model's limits *(CLO2, CLO5)*.

## 1. Four styles, four levels of readiness

| The person on this task | Style | The leader |
| :--- | :--- | :--- |
| Cannot yet, not confident | S1 Telling | Shows how, watches closely |
| Cannot yet, very willing | S2 Selling | Shows, explains and encourages |
| Can do, hesitant | S3 Participating | Asks, decides together, builds confidence |
| Can do, confident | S4 Delegating | Hands over the result, steps back |

Readiness belongs to **each task**, not to the person. Hanh is at S4 when calming customers but at S1 with new software. Khai is the reverse.

## 2. What does the evidence say?

This model is taught widely, yet the evidence is **mixed**. A 2009 study of 357 employees and 80 supervisors in Norwegian banks found it explained little extra. Later work in the same line found more support when leader and follower **agree** on the level of readiness.

The usable lesson: do not guess. Ask "On this task, where do you see yourself, and how much of me do you need?" Agree first, then choose the style.

> [!EXAMPLE] Example 4: Linh and Dat rate differently
> **Data:** five tasks on a scale of 1 to 4. Linh rates Dat: 2, 3, 1, 2, 2. Dat's own ratings: 2, 4, 3, 2, 3.
>
> **Sum:** they agree on 2 of 5 tasks, or 40%. The largest gap is the third task, handling refund demands: 1 and 3.
>
> **Conclusion:** they listen to a real call together. Dat sees a missed verification step; Linh sees that Dat stays calmer than expected. Both rate it 2 again and choose S2.

## 3. Vroom: who takes part in the decision?

The model of Vroom and Yetton picks participation by the **matter**. A short version, asked in order:

| Ask | No | Yes |
| :--- | :--- | :--- |
| 1. Does the quality of the decision matter? | Decide alone or let one person choose | Go to question 2 |
| 2. Do I have enough information? | Ask those who know, then question 3 | Go to question 3 |
| 3. Must the team accept it for it to work? | Decide alone after asking | Go to question 4 |
| 4. Do people share the goal, and is there time? | Consult everyone, then decide yourself | Decide together |

> [!EXAMPLE] Example 5: Three decisions in one day
> **The color of the meeting chairs:** quality does not matter. Let Dat choose.
>
> **The Tet roster:** it matters and needs acceptance, but everyone wants New Year's Day off, so goals differ. Consult each person, then Linh decides and explains.
>
> **How to cut repeat calls:** it matters, the team has the information, shares the goal and has two weeks. Decide together.

> [!TIP] Announce a change of style
> "From this week I will stop approving each message of yours, because three weeks passed without an error." Without it, a trusted person may feel forgotten.

> [!WARNING] A common mistake
> Labeling someone "an S1 person". Labels stick for years while ability changes monthly.

> Source: abstracts of Thompson and Vecchio (2009), Thompson and Glasø (2015, 2018), read through a research database; the four-question table is a short study version, not the full model of Vroom and Yetton.`,d4py7uy4jl:Ye,"1lq2mvri5k9":"Four layers of a situation",v6vm1ey5nv:Qe,c90x420um2:Ue,"1wz3429wm19":"In what is truly rewarded, not in what is written on the wall.","5lt9vozdod":"Fiedler's three factors","107g2q9imwx":"Relations with staff, task clarity, position power.","17o8v2juk6m":"Path-goal theory","17s4w0jefss":"Leaders adapt behavior to remove obstacles and clarify rewards.","82qgoossbk":"S1 to S4","6b09hvllv4":"Telling, selling, participating, delegating, task by task.",rwhrubzmfp:Je,"1sdhvhqiid6":"Mixed; better when both sides rate readiness alike.","1z932znwref":"First question in Vroom's table",apugrazphf:_e,qrm98kr7j0:$e,"1rrshx9s8ee":"Two days at home: quits down by a third, performance unchanged.","1t6emcnpyo":"When others make mistakes, what do we usually blame first?",faurehq3nx:Ze,"193kcuwq59j":"Weather and season","1tr6z8v8e0o":"Their character","2b9zeqg69ag":"Our own fault","2g4cc4m3suh":"Hence the two-column table that forces us to look at the situation.","2frnsycgmvj":'A company says "teamwork first" but rewards only the top individual seller. What will staff believe?',opyf1xtenw:et,"6dlsjddtv3":"Teamwork comes first","27vtz87j7bi":"Both matter equally","1dwsram2jix":"Neither matters",otzmjm0nou:tt,t14w3q583j:nt,"26olbh44sc0":"Relations-oriented","1g1zehgn2l":"Task-oriented","1y9xa2na7mk":"Leaving the team alone","1bftsn1rrug":"No style works",ocurlnj1mh:ot,d27ycs3b8j:st,daes95mttp:at,q5j2bni9ng:it,"27ecbw3ncie":"Move this person to another job",b6j7m9ob8i:rt,"1fbjwv3gqfo":"Readiness belongs to the task, not to the person.",wwpjovcj6q:ht,"18v6bseb3dy":"Hold a meeting about responsibility","1zmd7w1en98":"Reward those without late orders","25vr1afx52r":"Lower the target so it is easy","13v6ezetwgk":"Work with the technical team to stop the crashes","1y5og2mrcj6":"48 / 80 = 60% of the block is beyond the staff's reach, and only the leader can remove it.",p1wndpewpk:lt,"2csrm35hya1":"It is fully proven",q9bjh525nq:dt,djxw5z9klv:ct,"2dy1g1ibu8v":"Nobody has studied it","1ryvfrkoplu":"The model is useful to start a conversation. Ask staff instead of guessing readiness.",r89yglw3j3:ut,"1wsq8dehtyb":"Fully remote work raises productivity in every job",bihu0068l9:mt,u1zx11f3g9:pt,x914m2o90u:ft,x7etgb191x:gt,"228ekdsmba2":"What should be measured when managing a remote team?",k7tbbrgzwq:wt,"1tmxcwmiq43":"Agreed work results","25eh9prb1le":"Mouse movements",t1ph1oda1a:yt,"2dyaies7s5l":"The other three measure presence and destroy trust.",gy6zobivd:bt,"27bb9jh4rlq":"Slide design (CLO3)","21cec4ckivd":"Little text, sourced images, titles that state findings.","23sl1z7fjyn":"Content (CLO1, CLO2)","1rpvgs25n29":"All three corners of the leadership triangle, models used correctly, evidence given and other possible causes named.","12g73uo6wth":"Technical support (CLO3)","1k3macbbnej":"Sound, short video or images run smoothly, with a backup copy.","19yu3h1oeml":"Delivery and answers (CLO3)","13wroj2d0tv":"Opens with the hard moment, eye contact, every member speaks and answers with evidence.","1fcz0rrzl6":"Timing (CLO4)","1p6vzqs8zz6":"15 minutes, within 1 minute either way.","1f1u589w8":`> Lesson question: **a team follows every procedure and still slips; what is missing?**

After this lesson, you can tell management work from leadership work and find which one your team lacks *(CLO1, CLO5)*.

## 1. Two kinds of work

| Management | Leadership |
| :--- | :--- |
| Planning and budgeting | Setting direction |
| Organizing and staffing | Aligning people |
| Controlling and solving problems | Motivating and inspiring |
| Outcome: order, on time | Outcome: useful change |

The table follows John Kotter's well-known distinction. It separates **work**, not **people**. In the morning Linh builds the roster, which is management; in the afternoon explaining why the team must change how it handles complaints is leadership.

"Managers are ordinary, leaders are noble" sounds fine and does harm. Vision without a roster leaves customers unserved. A perfect roster nobody understands leaves the team behind the market.

## 2. Four boxes for a self-check

| | Weak management | Strong management |
| :--- | :--- | :--- |
| **Strong leadership** | Excitement, then chaos | Runs well and can change |
| **Weak leadership** | Drift | Orderly but stuck |

> [!EXAMPLE] Example 1: Linh's week in two colors
> **Data:** a 40-hour week: 14 hours of incidents, 9 of rosters and reports, 7 of meetings, 4 of one-to-ones, 6 of trying new methods with the team.
>
> **Sum:** work aimed at people and change: 4 + 6 = 10 hours, 25%. Three months ago it was about 6% (30 of 480 minutes a day).
>
> **Conclusion:** no ratio is right everywhere. But if it is zero for weeks, the team is merely being maintained.

> [!EXAMPLE] Example 2: One task, two layers
> **Case:** the company moves to new software. Management layer: training dates, accounts, the day the old system stops. Leadership layer: why change, what will be hard, what is in it for Hanh, who may say "not ready".
>
> **Conclusion:** without the first, nobody can log in on day one. Without the second, everyone can log in and still uses the notebook.

> [!TIP] Add one question to each management task
> After the roster ask: "Is there a way to avoid doing it like this next month?" That turns upkeep into a seed of change.

> [!WARNING] A common mistake
> Waiting for a title before leading. As Chapter 1 said, Dat, the newest, can still be the first to point out a better way.

> Source: John Kotter's distinction is common knowledge; the hours are assumed.`,"29tvymts733":`> Lesson question: **everyone says change is needed, so why does nothing change?**

After this lesson, you can use the change formula to find what is missing and read resistance as information *(CLO2, CLO5)*.

## 1. A formula for diagnosis

Change happens when:

$$D \\times V \\times F > R$$

- **D**: **dissatisfaction** with the present.
- **V**: a clear picture of the future, the **vision**.
- **F**: concrete **first steps**.
- **R**: **resistance**, made of effort, fear and habit.

Because it multiplies, one missing part means no change. Only dissatisfaction: complaints. Only vision: slogans. Only first steps: going through the motions. The numbers below help orderly thinking; they are not scientific measurement.

> [!EXAMPLE] Example 3: New software, rated three times
> **Data:** scale 0 to 5; resistance estimated at 30. October: D = 4, V = 2, F = 1. November: D = 4, V = 3, F = 2. December: D = 4, V = 3, F = 4.
>
> **Sum:** 4 × 2 × 1 = 8; 4 × 3 × 2 = 24; 4 × 3 × 4 = 48. Only December exceeds 30.
>
> **Conclusion:** everyone has long been tired of searching notebooks for 70 minutes a day. First steps made the difference: Dat sat beside each person for 15 minutes and copied their 20 most frequent callers.

## 2. Resistance is fear of loss

People seldom resist change itself; they resist what they will lose. Four common losses:

| Loss | Sounds like | Respond with |
| :--- | :--- | :--- |
| Power | "Everyone used to ask me" | A new role of real worth |
| Competence | "I am too old to learn" | Private training, room to be clumsy |
| Relationships | "With whom will I sit?" | Keep small groups where possible |
| Rewards | "How will bonuses work?" | Give the figures, protect the transition |

> [!EXAMPLE] Example 4: Hearing Hanh correctly
> **Case:** Hanh says: "The software fails; my notebook is safe." Linh is about to argue that errors are only 1%, then asks: "What would you lose without the notebook?" Hanh pauses and smiles: "Being the one everyone runs to."
>
> **Conclusion:** the stated reason is technical, the real one is standing. Linh invites Hanh to write the "customer tips" section of the new system, under Hanh's name.

## 3. Beware of the figure 70%

You will meet "70% of change projects fail" in many presentations. In 2011 Mark Hughes traced five commonly cited sources and concluded there is **no valid and reliable empirical evidence** for it. A leader loses credibility with a rootless figure; a student loses marks.

> [!TIP] Make the first step laughably small
> "This week each person enters just one customer into the new system." Small steps prove it can be done, and proof lowers resistance.

> [!WARNING] A common mistake
> Calling every objection "resistance". Objectors sometimes see a real hole in the plan. Ask before persuading.

> Source: [Hughes (2011)](https://research.brighton.ac.uk/en/publications/do-70-per-cent-of-all-organizational-change-initiatives-really-fa/), Journal of Change Management; the change formula and the types of loss are common knowledge; scores are assumed.`,"52tlemla5g":`> Lesson question: **is charisma a gift or a skill, and is it always good?**

After this lesson, you can explain the parts of charismatic leadership, tell a short vision and recognize ethical risks *(CLO2, CLO3)*.

## 1. Charisma has three sides

Max Weber used the word for authority that rests on belief in someone's extraordinary qualities. In the triangle of Lesson 1.2 it needs all three corners:

- **Leader:** vision, way of speaking, confidence and example, attention to each person.
- **Followers:** identify with the leader, feel stronger, willingly do more than asked.
- **Situation:** a crisis or work in which people depend on one another.

So charisma is not a possession carried around. The same person with the same speech may elsewhere earn only polite applause.

## 2. Telling a vision in 60 seconds

Linh speaks softly and plainly. These four parts still work for an introvert:

1. **A real person:** "Mrs. Tam, 71, called us three times about a burst pipe."
2. **What we cannot accept:** "Each time she had to tell the story from the start."
3. **The picture ahead:** "Next year she calls once, and whoever answers already knows her name."
4. **The invitation:** "This Monday each of us enters one customer like Mrs. Tam. I will go first."

> [!EXAMPLE] Example 5: Same content, two ways
> **Way one:** "The first-quarter target is to raise first-call resolution from 58% to 75%".
>
> **Way two:** Mrs. Tam's story, then the figure: "Today 42 of 100 people must call again like her. Let us bring it to 25".
>
> **Conclusion:** the sums are the same. Way one feeds short memory, way two gives a reason to get up early. Use both, story first.

## 3. The dark side

Charisma is a force, not a virtue. The same skills can lead people to harm. Four signs to stop:

- Questions are treated as betrayal.
- Credit goes to the leader, blame to the staff.
- Followers lose confidence when the leader is away.
- Figures may not be checked.

The shortest test: after a year with this person, do you **stand** more firmly or **depend** more?

> [!EXAMPLE] Example 6: An offer hard to resist
> **Case:** a spellbinding speaker invites Dat to quit and put VND 30 million into a "startup family", promising 15% of it every month. Asked for a license and accounts, the speaker says: "Successful people do not ask that."
>
> **Sum:** 15% a month is VND 4.5 million, returning the capital in under 7 months. No normal business can guarantee that.
>
> **Conclusion:** two signs at once: no questions, no checking of figures. Dat stays.

> [!TIP] Practice three small things
> Look at the listeners for the key sentence; pause two seconds after it; tell true stories with names (with permission). All three can be learned in a month.

> [!WARNING] A common mistake
> Imitating a famous speaker's voice. People trust consistency. A soft-spoken Linh who keeps promises is more worth following than one who shouts slogans.

> Source: Weber's concept is common knowledge; cases and characters are invented.`,"1atvugs2qzp":`> Lesson question: **fair rewards or inspiration: which is stronger?**

After this lesson, you can tell transactional from transformational leadership and combine them using evidence *(CLO1, CLO2)*.

## 1. Two kinds of relation

In **transactional** leadership both sides keep a bargain: you deliver, I pay in full. In **transformational** leadership followers rise above self-interest for a purpose they find worthy, and they grow. The syllabus calls it "qualitatively new leadership"; the usual name today is transformational leadership.

| Four transformational behaviors (Bass) | What Linh does |
| :--- | :--- |
| Idealized influence | Takes the first hard shift of Tet herself |
| Inspirational motivation | The story of Mrs. Tam |
| Intellectual stimulation | "If we started over, what would we do differently?" |
| Individualized consideration | 20 private minutes every two weeks |

On the transactional side are **contingent reward** (clear terms, kept promises) and **stepping in only when errors occur**. Lowest of all is **laissez-faire**: holding the post and being absent.

## 2. What do 626 correlations say?

Judge and Piccolo (2004) combined 626 correlations from 87 sources:

| Leadership | Overall validity |
| :--- | :---: |
| Transformational | 0.44 |
| Contingent reward | 0.39 |
| Laissez-faire | -0.37 |

> [!EXAMPLE] Example 7: Reading this table correctly
> **Data:** the first two rows differ by 0.44 - 0.39 = 0.05. The two styles correlate with each other at 0.80.
>
> **Analysis:** people who inspire usually also keep their word on rewards, so the effects are hard to separate. For some outcomes contingent reward was even stronger.
>
> **Conclusion:** the clearest row is the last. Absence does almost as much harm as the other two do good.

Correlations do not prove cause: a good team also makes it easier for a leader to inspire.

## 3. Build the lower floor first

> [!EXAMPLE] Example 8: Inspiring while owing bonuses
> **Case:** director Phong speaks beautifully of "the mission of the Vietnamese home" while CS2's third-quarter bonus, VND 9.6 million for 12 people, is unpaid. The room is silent.
>
> **Sum:** 9.6 / 12 = VND 0.8 million each. A small sum, yet a promise.
>
> **Conclusion:** pay on Wednesday, tell the mission on Friday. A fair bargain is the ground; transformation is built on it.

> [!TIP] One mark a week in four boxes
> Draw Bass's four behaviors and note one real act for each at the end of the week. A box empty for three weeks is next week's job.

> [!WARNING] A common mistake
> Looking down on "transactional". People need pay to live. Talking ideals to avoid talking money is a form of disrespect.

> Source: abstract of [Judge and Piccolo (2004)](https://academicnewsletter.sufe.edu.cn/info/372429), Journal of Applied Psychology; Bass's model is common knowledge.`,"1dz5h5ce3zz":`> Lesson question: **in your first 90 days as a leader, what happens in which week?**

After this lesson, you can draw up a 90-day change plan with milestones and measures and judge results with caution *(CLO1, CLO2, CLO5)*.

## 1. Kotter's eight steps

1. Create urgency with facts.
2. Form a guiding group, including respected people without titles.
3. Shape a vision that takes one minute to tell.
4. Communicate it often, by deeds too.
5. Remove obstacles, empower.
6. Create early, visible wins.
7. Do not stop early; use small wins to fix larger things.
8. Anchor the new way in hiring, rewards and training.

The eight steps distill consulting experience and make a handy checklist. Real life seldom runs in line; steps overlap and sometimes repeat.

## 2. Linh's 90-day plan

| Days | Focus | Actions | Good sign |
| :---: | :--- | :--- | :--- |
| 1–30 | Listen and clear | 12 one-to-ones; take down the penalty list; cut the morning meeting to 8 minutes | Someone says something hard to hear |
| 31–60 | Clear direction, small tests | Write the mission; Hanh trains newcomers; Thu writes scripts; compensation right of VND 200 thousand | One visible win |
| 61–90 | Hold and spread | The whole team on the new software; repeat the survey; report to Phong | Work runs while Linh is on leave |

> [!EXAMPLE] Example 9: After 90 days
> **Data:** CS2's leadership score rises from 2.75 to 3.35; first-call resolution from 58% to 71% (target 75%); nobody left this quarter against 2 in the last.
>
> **Sum:** 0.60 points; 13 of the 17 percentage points needed, or 76% of the way.
>
> **Conclusion:** real progress, not firm proof. A slow season also cuts repeat calls. Linh writes exactly that in the report and adds a comparison with CS1 over the same time.

> [!EXAMPLE] Example 10: Compare with a team that did not change
> **Data:** in the same quarter CS1 changed nothing, yet its first-call resolution also rose from 66% to 70%.
>
> **Sum:** the season's shared rise is about 4 points. What remains for CS2: 13 - 4 = 9 points.
>
> **Conclusion:** 9 points is a more honest estimate than 13. A leader willing to subtract from her own credit gains weight for the next claim.

## 3. A map of seven chapters

| When you meet | Go back to |
| :--- | :--- |
| "Am I doing well?" | Lessons 1.4, 1.5 |
| "Is this the right thing to do?" | Lesson 2.3 |
| "They do not listen to me" | Lessons 3.1, 3.2 |
| "Two people are fighting" | Lesson 3.5 |
| "They have no energy" | Lessons 4.1, 4.2, 5.5 |
| "I cannot keep up" | Lessons 5.1, 5.8 |
| "It works elsewhere but not here" | Lessons 6.1, 6.3 |
| "All want change, nobody changes" | Lesson 7.2 |

Linh still speaks softly and still worries. What has changed is the last morning meeting of the year: the phones ring wildly, Dat stands up to share out the work, Thu speaks first, and Linh listens. Leadership is everyone's business.

> [!TIP] Write to yourself in 90 days
> Note one habit to start, one to drop and one friend to remind you. Schedule the letter for day 90.

> [!WARNING] A common mistake
> Celebrating too soon. Step 7 is skipped most: the team has barely settled and the leader is off to the next idea.

## Exercises and self-check

1. Rate D, V, F from 0 to 5 for a change you want in class or a club. Which is lowest? Write one action to raise it.
2. Team A rises from 40% to 55% after a change; team B changes nothing and rises from 42% to 48%. Estimate the part due to the new method.
3. Write your own 90-day plan: three phases, each with two actions and one sign.

> [!NOTE] Answers
> Question 1: the action must be doable this week. Question 2: 15 - 6 = 9 percentage points, assuming the teams are alike in all else. Question 3: a good sign is something others can see, not your own feeling.

> Source: Kotter's eight steps are common knowledge; all Tidy Home figures are assumed. The 90-day plan is an addition to the syllabus.`,"15l8rnv0h7r":"Management and leadership","36ptb2vhei":"Management brings order, leadership brings useful change; one person needs both.","1plzgp7pn9r":"The change formula","20cs4wcnpwx":"Four losses","8j4pho031r":"Power, competence, relationships, rewards.","22nr5h6fc4e":"The 70% failure figure","1akhtdq7nq1":"Hughes (2011): no reliable empirical evidence.","1piozlo3wy7":"The test of charisma","246cu184gx1":"After a year, do followers stand more firmly or depend more?","5ra4mics79":"Four transformational behaviors","1b15p0oa5pl":"Example, inspiration, stimulating thought, care for each person.","23hg92gg37r":"Figures from Judge and Piccolo",odaanj4ljx:kt,"2aqdvh475zh":"Kotter's step 7","154r4k173hs":"Do not stop early: use small wins to fix larger things.","1bbdz6gc1g2":"Which task is leadership more than management?","1n354ylys3l":"Drawing up next week's roster",k1wd4c44zt:vt,"19ks7m8adey":"Helping people see why service must change","15bzgplt8cv":"Preparing the monthly report","29zjx0brknl":"The other three create order. Both kinds are needed and one person can do both.","2d79r5aotvf":"A group has D = 5, V = 4, F = 0 and resistance 20. What comes first?","1f8uc5a4o5o":"Offer one small, concrete step for this week","1nagvg85lyf":"Speak louder about how bad things are","10uybmyrjzd":"Rewrite the vision more beautifully","1kibdrzchae":"Discipline those who object",w3xf4a67ft:At,wzxf0r7va5:Tt,"8roc7nwwpr":"Money rewards","1jay5jx1ohq":"Power and standing","165k7onr01n":"Ties with shift mates","1d311p8f74j":"Health",qbwq3d8rto:xt,"1fi9xsrg8dq":'You plan to write "70% of change projects fail" in your essay. What is right?',"1z7xd8zts0s":"Write it, everybody knows it",idld9r1qx3:Lt,mg9400y04j:Ct,qeoib9bgsk:qt,wtaqxhjd2a:It,r5p8bz7at8:St,y8m42ebz1e:Wt,"20jr5og6dbl":"Staff grow more confident working alone","16zzg5hyp7e":"Figures are open to the whole team",og9h2fwpow:Et,prmut42yre:zt,"9c64g3uv1q":"Which conclusion fits the study by Judge and Piccolo?","10on35cgge8":"Contingent reward is useless","1fb9axn1h28":"Laissez-faire does no real harm","17mtjetbiha":"Kept rewards and inspiration both help, while absence harms","21zgmdk5s23":"Transformational leadership surely causes high performance",jyi3o791xq:jt,vexxvchh46:Nt,"103bo6p4f0v":"About 13 percentage points",p9y9f77r0k:Dt,"1nykq7euubx":"About 23 percentage points","4kvet2diif":"About 11 percentage points","1akjswty1s3":"18 - 5 = 13. Team Y shows how much may come from the season, assuming similar teams.","1w96574d0iz":"After 60 days the numbers improve and the leader wants to move to another project. By Kotter, what is the main risk?",de8tkrybed:Pt,"1kwnpkyuyol":"The old way returns because the new one has not taken root",lal58apvh6:Ot,"195x3ntejc6":"There are too many early wins","1ernbh5v14k":"Steps 7 and 8: keep the pace, then build the new way into hiring, training and rewards.","25vliuo50ju":`> **AI use level: AI-1 (AI-assisted).** Your group may use AI to go over concepts, check spreadsheet formulas and spelling. The analysis, figures, arguments and wording must be your own. Never put anyone's personal data into an AI tool. At the end state: which tools you used, for what, and what you checked and changed.

## Requirements

A group essay of 3,000 to 4,000 words, due in week 9, on **one** of three topics *(CLO1, CLO2, CLO4, CLO5)*:

1. **A 90-day plan for one Tidy Home team.** Choose CLEAN2, REPAIR2 or SALES. Diagnose with the survey file, then write a three-phase plan as in Lesson 7.5.
2. **Leadership in a real organization** that your group may study: an anonymous survey of at least 10 people or 3 interviews, then three costed changes.
3. **Leading a technology or AI change** in a small team: analyze D, V, F and resistance, write rules for responsible AI use and how to measure.

## Five parts

1. **Setting and question:** which team, what problem, why it is worth solving, with one figure.
2. **Diagnosis:** from three corners (leader, followers, situation). Keep measured facts apart from guesses.
3. **Options:** at least two, comparing cost, benefit and risk, then why you choose one.
4. **Plan:** actions, owners, milestones, measures and what you will do if they do not improve.
5. **Conclusion and commitment:** three points to remember, limits of the work and one leadership habit each member will practice for 90 days.

> [!TIP] Start from the spreadsheet
> For topic 1 compute your team's scores and check them against the "data and known numbers" page. One wrong figure at the start spoils the whole plan.

> [!WARNING] Protect those who answered
> State the purpose, keep it voluntary, record no names. If a group has fewer than 5 people, merge it so nobody can be recognized.`,"208ah63mgbd":"Structure (CLO4)",t56rkxuq83:Rt,"2gb6fpaaxl9":"Content of the parts (CLO1, CLO2, CLO5)","1mu2hnsdzr4":"Diagnosis with data, models used correctly, a plan with actions, owners, milestones and costs.","137068wpkb3":"Argument (CLO1, CLO2)","1g2aoyeahy5":"At least two options compared, correlation kept apart from cause, assumptions stated.","1pts3i9vym0":"Conclusion and commitment (CLO4, CLO5)","1ibu1osmht":"Answers the opening question, states limits, one leadership habit per member with a way to track it.","8wut7c80x3":"Format and citation (CLO4)","129yikcwf1r":"Few errors, at least six sources in APA 7, AI help stated and contributions listed.","24z86fufplg":"Which three elements make leadership a process?","105k5h1s6iw":"Title, pay, office",czr2ahz6po:Ft,bfequ5krzw:Mt,"1hql8jk460e":"Results come from the interaction of the three, not from one alone.",rkd7pa17qa:Ht,"8i4nba5z9s":"Being liked and looked up to","19yngalyj7b":"An appointed post","1czw8xfjlwm":"The ability to punish","1h14mtg77ur":"An approved budget","3fn3csx73p":"It belongs to the person, so it goes with you when you leave the post.","25ppexnn74s":"According to Herzberg, what do adequate pay and clear rules usually do?","2dmyb9irrnx":"Create lasting enthusiasm","26yf2dub88s":"End dissatisfaction","2csc5dbgoq5":"Replace recognition","1ycvhm0eml9":"Lower performance","1zx9ndydwsy":"They are hygiene factors. Enthusiasm comes from achievement, recognition and the work itself.","1rif8yj2hpg":"In negotiation, what is the use of your best alternative to an agreement?","1aiqjtvv13p":"It angers the other side","6ff6cjkohs":"It helps you talk faster","19p9kyjua4e":"It replaces preparation","18ktq5h9xba":"It tells you when to walk away","4i7iyu3mpy":"Knowing it, you will not accept a deal that is worse.",sw8tet6f6k:Vt,"19owt72p2k4":"Forming","5wlvoquxue":"Norming","25t90ps921p":"Adjourning","2at31ap81n2":"Storming","17ehzepj2mb":"The leader keeps debate on the task instead of stamping it out.","8gnjvk9g6d":"When delegating, what must the leader keep?","1cipuh1rg4q":"Every small decision","81acihfyne":"All the information",a02o5ydaol:Gt,izl0iocpqo:Bt,"23s9pj3esz":"Authority can be delegated; final accountability cannot.",nitt3lz92c:Kt,"239gbgx41ph":"Sitting in the same place","5xstrlga2k":"Members' seniority",l1wr01o88p:Xt,"16jhg3pd7lj":"The other three showed no significant link in that study.","19cgwhmyj0l":"A team hits its call target but 5 of 12 people left during the year. Which comment is right?","6zusuzlf09":"Leadership is good because the target was met","1ji8x8yfnib":"Short-term results hide a large human cost","1go7ly54otf":"Nothing can be said about leadership",a8t9s3sew7:Yt,"1rd5pvqne0y":"Measuring leadership needs results, the state of the team and staying power. Here 41.7% have left.",blpkrextdc:Qt,"1yeynizjz93":"Advise them not to compare",zfzmeleek4:Ut,"2e1g312faeh":"Check the roster, publish the rule for sharing shifts and correct the gap","1its0220s1":"Give one day off and leave it","1aissnc3q5w":"People compare what they give and get. A clear process restores the sense of fairness.","1fkcg7phmyv":"Two staff quarrel because one promises customers a time the other cannot meet. Which approach solves the root?","1g9l9cyjntv":"Tell both to give way","1aklm78q0i7":"Move them to different shifts","1gsdmkvhye9":"Side with the older one","1kf4a5y09qk":"Look at the data together and agree on the time that may be promised","1yz5vzqgxox":"The conflict sits in the process. Joint search for the cause lasts longer than avoiding or splitting.","2c0ljdmaijr":"A manager's week is full of urgent matters, with no time to train newcomers. What should be done?","1wrzt77puqx":"Book the training first and let urgent work fill the rest",nk1zuao1g8:Jt,"2cq963m39b9":"Work late every night",cmqgxfr3zy:_t,"5j9lnax34z":"Important but not urgent tasks never remind us, so they go into the calendar first.","1quma4ycw2j":"Which delegation is most complete?","12foo1v0sew":'"Please do the report"',"1vzbyqa5vn0":'"A one-page report on late orders by Friday noon for my meeting; we review a draft on Wednesday; ask Thu if stuck"',wf59eoqzr3:$t,"295j1oj3uiq":'"Do it any way you like"',"14cakvc6rym":"It gives the result, reason, deadline, checkpoint and where to ask.","1i1xxz3eoj7":"An employee can do the task but hesitates. By Hersey and Blanchard, which style fits?","1oqv6iffw15":"Telling step by step","1jjv1y77wnz":"Participating: ask, decide together, build confidence","1pchp0tpp69":"Full delegation","2grnyc750n":"Wait until they are confident","18r8u0sq079":"This is S3. Ask how they rate themselves, since the model works better when both agree.","1oazr4i7kx0":'You read "feedback raises results on average, but over a third lowers them". What should a leader conclude?',"1h9uibp11y1":"Stop giving feedback",bbieja4oht:Zt,hlblmb1jjy:en,"1bvlmsd7y02":"Only praise, never criticize","1jctig3eb03":"A positive average does not mean every case is good. Feedback aimed at the person tends to backfire.","4s8rp8tym5":"A team of 20 lost 6 people in a year. Replacing one costs VND 24 million. The firm's average is 15%. What is the cost above average?","1inmd9vh9km":"VND 144 million","1jzqa2aged8":"VND 24 million","13n0h7wplzw":"VND 36 million",n20zlsflcb:tn,j18e0hi2er:nn,"1wflys67xx8":"Three people score (can do, will get, worth): An 0.9, 0.9, 0.2; Binh 0.3, 0.9, 0.9; Chi 0.9, 0.2, 0.9. Whom does a bigger bonus help most?","289dfum6fw9":"An, since the present reward is not worth it to An","1cj8akbmogp":"Binh, who cannot do the task yet","8oq6wryk5b":"Chi, who does not believe it will come","2ezto2v0tdj":"All three equally","1mw49s0axxe":'Binh needs training and Chi needs to see promises kept. Only An has the lowest score on "worth".',"6kgfwcupu0":"In a meeting the director speaks first, everybody nods, and worries surface in the corridor. What should change next time?","70ij9i9zg9":"Write views first and let the director speak last",xtk7fz2aeg:on,"1tb5shnumoo":"Invite more people",m6hi4f2wwq:sn,"1fm0q5tgdpm":"These are signs of groupthink. Raising hands at the start only adds pressure.",nbdibulq5p:an,"12e3rf4xxel":"Fair, since all are fined alike",aw36mf3h2l:rn,"1kvlw9cfssm":"Allowed if the money buys the team a meal","11mh7q8vhg2":"Wrong only because the fine is too high","1yravwax29x":"Article 127 bans fines in place of discipline, whatever the sum or use. 1,800 / 100 = 18 times.",l9aozdzyyo:hn,"1xhbooswziw":"Write more slogans for the vision","2cz29kkp2o3":"Break the first step into more steps","6cgys649ez":"Show the data and let people hear troubled customers directly","2757senfm4h":"Start at once and discipline the slow","1wjofmfmpa0":"In D × V × F the D is near zero. Facts from customers raise it better than threats.",c9fa8btjua:ln,"18l51dnkcsz":"Poor leadership is the only cause of leaving",qfke2gwtcj:dn,jqgsgxzzcp:cn,"1cylkgc8mp9":"The two clearly go together; pay, tenure and area need checking","24wwx0jbf1o":"The large gap deserves action, yet observational data do not rule out other causes.",g4efrsvod6:un,ir5gihcpl9:mn,"2g9kagz2liq":"The course has 7 chapters over 9 weeks, follows syllabus 079769 and adds lessons on negotiation, conflict, group decisions, remote teams, AI and the 90-day plan. Read the study guide, open the data page, then go to Chapter 1 to meet Linh on her first day as team lead. Form your group early, as Assignment 1 starts this week. You can ask questions in the Q&A section of each lesson."};export{Gt as a02o5ydaol,l as a0cc43smus,Yt as a8t9s3sew7,Ve as a9u7s33uef,le as adxrhct0x9,i as aidfhdgskw,w as aml1xy1nm7,_e as apugrazphf,se as au362uqxth,rn as aw36mf3h2l,B as azzwtttjma,rt as b6j7m9ob8i,N as bbhhw67x6a,Zt as bbieja4oht,Mt as bfequ5krzw,mt as bihu0068l9,Qt as blpkrextdc,Fe as bw85whfksb,m as bxw21c294h,j as c8xa73kqzp,Ue as c90x420um2,ln as c9fa8btjua,_t as cmqgxfr3zy,de as cya47r22q6,Ft as czr2ahz6po,st as d27ycs3b8j,Ye as d4py7uy4jl,at as daes95mttp,Pt as de8tkrybed,pn as default,Ae as dgxrqlzq1n,ct as djxw5z9klv,Q as dokoqz9tz1,P as e3uejaz44r,me as e865hdlqbi,qe as en1ai9t69,te as eozavgckol,Ze as faurehq3nx,X as fhojnichw1,t as fmj6ng6juf,v as folpgplh52,un as g4efrsvod6,E as gqq51lttm3,bt as gy6zobivd,Ce as h12tl4vm2p,_ as h95xoibda5,je as her5cd44go,en as hlblmb1jjy,F as i2ycfecoty,re as i7bwukzebr,G as iaqjt0xawy,Lt as idld9r1qx3,Oe as ihk065x9pu,Ne as ikng62qxsm,c as iou7joywbh,mn as ir5gihcpl9,Bt as izl0iocpqo,nn as j18e0hi2er,$ as j4bdvl8155,ie as j4cjqryxpl,Z as jmejlx4abu,cn as jqgsgxzzcp,oe as jswe8b0og6,jt as jyi3o791xq,vt as k1wd4c44zt,wt as k7tbbrgzwq,Ee as ke71y8u7w2,Re as kmi575kvsc,R as kruv9lkcfi,Xt as l1wr01o88p,hn as l9aozdzyyo,Ot as lal58apvh6,r as lap2zos3zf,f as lveg5rt0lu,Ie as lw55k0xtg7,sn as m6hi4f2wwq,ge as m9hq1yucbl,Ct as mg9400y04j,b as mh4fwj3hbz,L as mj7bm54fz9,Pe as mvmz4qqpxi,tn as n20zlsflcb,V as n86wkzzp3n,an as nbdibulq5p,Kt as nitt3lz92c,Jt as nk1zuao1g8,ye as nnstehq80y,ce as o0i9tgyogx,J as o1lplwfvwi,I as o68ir445rk,We as o6qoigulwx,ot as ocurlnj1mh,kt as odaanj4ljx,Et as og9h2fwpow,S as oj7s3yjl3q,et as opyf1xtenw,be as osbs1r83nf,tt as otzmjm0nou,Ke as ou1xpogw56,lt as p1wndpewpk,Xe as p2tx9i5b3k,d as p5ffyo7nfa,Dt as p9y9f77r0k,k as pg6id47hm9,x as pmtfeozg52,zt as prmut42yre,we as pumitjsho7,T as pvh5dfech9,ze as px9vlq3nbt,s as pya7231s0p,M as q571yu12gr,it as q5j2bni9ng,dt as q9bjh525nq,O as qbmpskm5ox,xt as qbwq3d8rto,Le as qdscv8mf8q,qt as qeoib9bgsk,dn as qfke2gwtcj,u as qqrk12937d,$e as qrm98kr7j0,Te as qrx6643osh,z as qub7eue534,pe as qys5fggb0,Ge as r3him2ih4w,Me as r4vyjjoaku,St as r5p8bz7at8,ut as r89yglw3j3,Ht as rkd7pa17qa,Je as rwhrubzmfp,H as rx4ydjjxmb,h as rys15i02e2,y as skhxsnna0a,p as smn4x9ie6h,Vt as sw8tet6f6k,nt as t14w3q583j,a as t1hvtbv2oh,yt as t1ph1oda1a,Rt as t56rkxuq83,o as t8rdwekj7c,xe as tly0ajign2,g as tnrknzjw6e,fe as ts4g2shaz6,n as tvhe2lxf3j,pt as u1zx11f3g9,U as u3fefdcv6i,ne as u3pzydlisr,Se as u957a3dzn7,ke as v2vlhh0vlx,ue as v693sx3eum,Qe as v6vm1ey5nv,Nt as vexxvchh46,W as w04ciadjj7,At as w3xf4a67ft,He as wc15r2z1dq,$t as wf59eoqzr3,ee as wpdhjfw1wp,A as wptxvck6k1,It as wtaqxhjd2a,ht as wwpjovcj6q,Tt as wzxf0r7va5,Y as x3eb9d3tua,e as x3utnu2k5u,gt as x7etgb191x,ft as x914m2o90u,q as xakk8kt3g3,C as xe94opsgi2,ve as xoumbl5be2,on as xtk7fz2aeg,Wt as y8m42ebz1e,D as ybwh9d900t,De as z58rb7err7,ae as z7jl6i7et4,Be as zae0ibdipe,Ut as zfzmeleek4,he as zwvg5n63f5,K as zznsnckbuk};
