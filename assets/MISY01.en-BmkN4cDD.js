const e="The article [Logistics costs in Viet Nam](https://tapchicongthuong.vn/toi-uu-hoa-chi-phi-logistics--tao-dong-luc-thuc-day-xuat-khau-552033.htm) appeared in Tap chi Cong Thuong on 22 September 2026, in Vietnamese. As you read, look for three things: which denominator the logistics cost uses, the share of each mode of transport, and the targets for 2035. Then compare with the cost per order at Warm Kitchen in Lesson 5.1.",n=`> Lesson question: **Thao asks "how many pressure cookers are left?" and gets three different numbers. Is the fault in the people, the machines or somewhere else?**

After this lesson, you can tell data from information and explain why one simple question gets several answers *(CLO1)*.

## 1. Meet Warm Kitchen

**Warm Kitchen** is a fictional company selling kitchenware: 8 shops, one main warehouse, an online channel, 120 staff and revenue of about VND 10 billion a month. Thao is the director, Long runs the systems, Binh heads the warehouse and Nga is the chief accountant. The whole course follows these four people.

Today the sales software shows 42 cookers, the warehouse spreadsheet says 35 and the accounts say 51. Nobody is lying. The sales software has not subtracted online orders, the warehouse has not recorded returns, and accounting has not received this week's dispatch notes. Three places record **the same events at three different times**.

## 2. Data, information, knowledge

| | What it is | At Warm Kitchen |
| :--- | :--- | :--- |
| Data | Raw records of events | "K042, 3 items, 14:05" |
| Information | Processed data that mean something to someone | "K042 sold 21 this week, double last week" |
| Knowledge | Understanding that guides action | "A month before Tet, large pots sell fast, so order 3 weeks early" |

Good information is **correct, complete, timely and given to the right person**, and it costs less than the benefit it brings. The figure 42 was not timely, so even with working software Thao would decide wrongly.

## 3. What is an information system?

An **information system** is a set of people, processes, data and technology working together to **collect, process, store and distribute information** for daily work and decisions. Software is only one piece. Warm Kitchen has plenty of software but no system, because nobody has set where returns are recorded and by what time.

> [!EXAMPLE] Example 1: The price of one wrong number
> **Case:** trusting the figure 42, the online clerk accepts a wholesale order for 40 cookers. The warehouse has only 35. Warm Kitchen is 5 short, loses VND 180 thousand of profit on each, and gives 5% off the whole order of VND 32 million to keep the customer.
>
> **Sum:** 5 × 180 = 900 thousand VND; 32 million × 5% = VND 1.6 million. Total: VND 2.5 million.
>
> **Conclusion:** the value of an information system lies in better decisions, not in nicer screens.

## 4. Why does global business need it more?

Warm Kitchen imports pans from Thailand and China. One shipment passes a factory, a shipping line, customs and the warehouse: four organizations, three languages, two currencies. Nobody can phone every stage daily. Information systems let organizations in many time zones **look at one shared status**. In return the firm must handle different currencies, languages, tax rules and data laws.

> [!TIP] Try it where you work or study
> Pick a simple question such as "how many customers this week?" and ask three people in three departments. If the answers differ, you have found an essay topic.

> [!WARNING] A common mistake
> Calling any software an "information system". New software with old recording habits only adds a fourth number.

> Source: common knowledge in the field; Warm Kitchen is a fictional case.`,t=`> Lesson question: **the warehouse has bought barcode scanners, so why are orders still picked wrongly?**

After this lesson, you can draw the component diagram of a system and find its weakest part *(CLO1, CLO4)*.

## 1. The five components

| Component | Check question | In the Warm Kitchen warehouse |
| :--- | :--- | :--- |
| People | Who does it, and were they trained? | 12 people, 7 trained on the scanner |
| Process | In what order, and who checks? | Scanning at packing is not required |
| Data | What is recorded, and are codes consistent? | 38 products have two barcodes |
| Software | Does it do what is needed? | It can warn about a wrong scan |
| Hardware and network | Is it enough and stable? | 4 scanners, weak signal in area C |

The last two rows are **information technology (IT)**. The first three are where faults hide most often. Going down the table answers the opening question: the scanners are fine, but the process does not require them, barcodes are duplicated and 5 people were never trained.

When you draw a component diagram (as you will in Assignment 1), draw five blocks, add arrows for data moving between them and write the name of the person responsible for each block.

## 2. Three roles of IT

- **Automate:** do the same work faster. Print receipts instead of writing them.
- **Inform:** show what could not be seen before. Know which warehouse area makes the most errors.
- **Transform:** remove a step or create a new service. Customers track their own order instead of calling.

Most IT money in small firms stops at the first role. Competitive advantage usually lies in the second and third, because rivals can buy the same software but find it harder to copy your processes and data.

> [!EXAMPLE] Example 3: What does each short delivery cost?
> **Data:** November had 6,000 online orders, 5,700 delivered in full. Each short order costs about VND 120 thousand to redeliver and make up to the customer.
>
> **Sum:** 6,000 - 5,700 = 300 orders, or 5%; 300 × 120 = VND 36,000 thousand, or VND 36 million a month.
>
> **If scanning at packing is required:** Long expects errors to fall to 1.5%, or 90 orders. That saves 210 × 120 = VND 25,200 thousand, or VND 25.2 million a month.
>
> **Conclusion:** fixing process and data is usually cheaper than buying more devices. The 1.5% is an assumption to test for a week at one packing table.

> [!TIP] The weak-link rule
> Score each component from 1 to 5. Invest first in the lowest score, because the whole system is only as strong as that part.

> [!WARNING] A common mistake
> Drawing only servers, computers and networks. That is an infrastructure diagram, not an information system, because people, processes and data are missing.

> Source: common knowledge; the November delivery data come from the course's simulated file deliveries.csv.`,o="Data versus information",s="System for daily transactions, the data source for every layer above",a="A column pointing to another table's primary key",r="A gateway for two programs to exchange data without retyping",i="Which system records each sale at the till?",h="The warehouse has good software and scanners, but the process does not require scanning at packing. Which component should be fixed first?",c="Hardware",l="A company rents SaaS accounting software. Which task is still its own?",d="Because it is too long",u="Buying, by VND 48 million",m="Renting, by VND 192 million",p="The two are equal",f="Buying: 240 + 6 × 24 = 384. Renting: 14 × 24 = 336. The gap is VND 48 million.",y="VND 30 million",w="Give full rights to see everything it can do",g="Refuse all AI tools",b="Payments are hard to undo, so start with low rights and keep a human approver.",v=`> Lesson question: **how many departments does one online order pass before the money reaches the bank?**

After this lesson, you can draw the path of an order through the departments and name the system serving each stage *(CLO1, CLO2)*.

## 1. Look by process

An organization chart shows who reports to whom. It does not show how work flows. One online order at Warm Kitchen passes six stages:

1. The customer orders and a clerk confirms.
2. The warehouse checks stock and picks.
3. The carrier collects and delivers.
4. Accounting issues the invoice and reconciles cash on delivery.
5. Customer care records reviews and returns.
6. Purchasing reorders when stock runs low.

Every handover is a chance to lose data. Good information systems are designed along this **horizontal flow**, not room by room.

## 2. Six functional systems

| System | What it manages | Main user | Lesson |
| :--- | :--- | :--- | :---: |
| **FRM**: financial resources | Cash, receivables and payables, books | Nga | 2.2 |
| **HRM**: human resources | Files, attendance, pay | HR office | 2.3 |
| **CRM**: customers | Customer files, sales leads, service | Sales | 2.4 |
| **SCM**: supply chain | Forecasts, orders, suppliers | Purchasing | 2.5 |
| **WMS**: warehouse | Locations, receiving, picking, dispatch | Binh | 2.6 |
| **MIS**: management reporting | Figures drawn from the other five | Thao, department heads | 2.7 |

Note the last row: MIS does not sit beside the other five. It is a **reporting layer** that draws on them. In many books MIS is also the name of this whole subject.

> [!EXAMPLE] Example 1: Counting retyping
> **Observation:** the name, address and product codes of one order are typed into the sales software, the warehouse spreadsheet, the carrier's site and the accounting software: 4 times, about 1 minute each.
>
> **Sum:** only the first is needed. 3 extra times × 6,000 orders = 18,000 minutes, or 300 hours a month.
>
> **Conclusion:** counting retyping is the fastest way to find where systems should be connected.

> [!TIP] Follow one real order
> Ask to follow one order from placement to payment. Note who touches it, which software is opened and how long it waits. Half a day of this beats ten meetings.

> [!WARNING] A common mistake
> Letting each department buy the software it likes. Six good programs that do not connect are six islands, with staff ferrying data between them.

> Source: common knowledge; the counts and times are assumptions of this course.`,k=`> Lesson question: **customers buy only a little more, so why is there chaos at the end of the chain?**

After this lesson, you can explain the bullwhip effect and compute the reorder point of one product *(CLO3)*.

## 1. What does SCM handle?

**Supply chain management (SCM)** coordinates the flows of goods, information and money from suppliers to final customers. SCM software has two halves: **planning** (forecasts, how much, when) and **execution** (purchase orders, tracking, receiving). The first looks ahead, the second runs daily.

> [!EXAMPLE] Example 5: The whip cracks
> **Shop:** sells 100 pans a week, this week 110. Worried about running out, the shop orders 120 from the warehouse, up 20.
>
> **Warehouse:** sees orders up 20 and orders 140 from the importer, up 40.
>
> **Importer:** sees 40 more and orders 180 from the factory, up 80.
>
> **Conclusion:** real demand rose 10%, while the factory saw 80%. Each level looks only at the **orders of the level below**, not at real sales, and adds its own cushion.

The cure is information: let every level see **sales at the till**, order smaller and more regularly, and avoid jerky promotions. It is the clearest case of an information system making money without one more employee.

## 2. When to reorder?

**Reorder point** = daily demand × waiting days + safety stock. K042 sells 20 a day, waits 15 days and keeps 60 as safety stock: 20 × 15 + 60 = 360. The system asks for an order at 360, not at zero. If the supplier shares its production plan and the wait falls to 10 days, the point is 260, so 100 fewer cookers sit in stock.

| Data to share | From | Purpose |
| :--- | :--- | :--- |
| Daily sales | Warm Kitchen | Suppliers read real demand |
| Available stock | Both sides | Avoid double ordering |
| Expected arrival | Suppliers, carriers | Promise customers the right date |

> [!TIP] Start with three suppliers
> Share one weekly sales table with your three largest suppliers. You need no new software to try it.

> [!WARNING] A common mistake
> Using shop orders as demand when forecasting. Use real sales, and remember that sales of 0 on an out-of-stock day do not mean nobody wanted to buy.

> Source: common knowledge on supply chains; example figures are assumptions.`,A=`> Lesson question: **the stock difference is only VND 11 million out of VND 4.6 billion, so is the warehouse doing well?**

After this lesson, you can describe the flow of goods in a warehouse, compute stock accuracy and point to the area to fix first *(CLO2, CLO3)*.

## 1. Five steps in a warehouse

1. **Receiving:** scan, count, compare with the purchase order.
2. **Putaway:** the system names a shelf, the worker scans it to confirm.
3. **Picking:** combine orders and walk the shortest round.
4. **Packing and checking:** a last scan; a wrong code sounds an alarm.
5. **Dispatch:** hand over to the carrier; everyone sees the new status.

A **warehouse management system (WMS)** differs from ordinary stock software in one way: it knows **which shelf** holds the goods and tells each worker the next step.

## 2. Measuring accuracy

Binh had 500 product codes counted and compared with the system; the result is in [stock_count.csv](https://staging-store.vneconomics.com/assets/misy01/stock_count.csv). A code counts as correct when the quantity matches exactly.

| Area | Codes | Matching | Accuracy | Net difference | Total deviation |
| :---: | ---: | ---: | ---: | ---: | ---: |
| A | 200 | 190 | 95.0% | -2.9 | 5.4 |
| B | 180 | 160 | 88.9% | -5.0 | 11.3 |
| C | 120 | 80 | 66.7% | -3.1 | 25.7 |
| Total | 500 | 430 | 86.0% | -11.0 | 42.3 |

Money in the table is in million VND.

> [!EXAMPLE] Example 6: Shortages and surpluses hide each other
> **Net difference:** the system value is VND 4,626 million and the count is VND 11 million lower, or 0.24%. It looks great.
>
> **Total deviation:** adding the size of every gap without offsetting gives VND 42.3 million, nearly four times as much. 45 codes are short and 25 are over.
>
> **Conclusion:** accountants care about the net; customers suffer from the total. Start with area C: 24% of codes but 57% of the wrong ones.

Counting the whole warehouse once a year is too late. **Cycle counting** checks a few dozen codes a day: class A items (few codes, most revenue) monthly, the rest less often.

## 3. Vietnam perspective: robots in the warehouse

According to Znews on 8 February 2025, Viettel Post uses about 200 self-driving robots in its Hanoi warehouse and says capacity rose to about 4 million parcels a day. The fashion chain Yody uses 48 sorting robots from Viettel Post with WMS software, up to 36,000 items a day (Nguoi Quan Sat, 8 January 2025). What they share: **clean product codes and WMS came first, robots later**. The performance figures come from the companies themselves.

> [!TIP] Keep fast sellers within reach
> Look at the 20 most picked codes last month and move them near the packing table. It costs no software and shortens walking this very week.

> [!WARNING] A common mistake
> Changing the system figure to match the shelf without a reason. It will drift again and nobody will know why. Every adjustment needs a reason code.

> Source: [Znews, 8/2/2025 (in Vietnamese)](https://znews.vn/tham-vong-cua-viettel-post-post1530083.html); [Nguoi Quan Sat, 8/1/2025 (in Vietnamese)](https://nguoiquansat.vn/robot-made-by-viettel-post-giup-giai-bai-toan-kho-cua-yody-tang-gap-doi-nang-suat-xu-ly-100-000-san-pham-moi-ngay-190729.html); the count file is simulated.`,T=`> Lesson question: **the budget covers one system this year. FRM, HRM, CRM, SCM or WMS?**

After this lesson, you can design an exception report and use a weighted score to choose which system to do first *(CLO1, CLO2, CLO4)*.

## 1. Three kinds of management report

| Kind | When | At Warm Kitchen |
| :--- | :--- | :--- |
| Periodic | On a fixed schedule | Revenue of 8 shops every Monday |
| Exception | Only when a limit is passed | Warehouse areas below 90% accuracy |
| On demand | When a new question comes up | Which carrier is often late on far routes? |

Exception reports save the most time because they stay silent when all is well. Apply the 90% limit to the table in Lesson 2.6: area A at 95.0% is not reported, area B at 88.9% and area C at 66.7% are. Thao reads two lines instead of three, and with 40 areas the gain is far larger.

## 2. Scoring the choice

Do not ask "which software is best?" Ask "which process hurts most, and can we manage it?" Long's team scores from 1 to 5 on three weighted criteria:

| System | Benefit (50%) | Ease (30%) | Others need it (20%) | Score |
| :--- | :---: | :---: | :---: | :---: |
| FRM | 3 | 4 | 5 | 3.7 |
| HRM | 2 | 4 | 1 | 2.4 |
| CRM | 3 | 3 | 2 | 2.8 |
| SCM | 4 | 2 | 3 | 3.2 |
| WMS | 5 | 3 | 4 | 4.2 |

> [!EXAMPLE] Example 7: Is the result robust?
> **Original result:** WMS leads with 4.2, FRM is second with 3.7.
>
> **Try weights of 30%, 40%, 30%:** WMS = 1.5 + 1.2 + 1.2 = 3.9; FRM = 0.9 + 1.6 + 1.5 = 4.0.
>
> **Conclusion:** the ranking flips when ease matters more. A score does not decide for you; it shows whether the team disagrees on weights or on scores. Warm Kitchen chooses WMS because it has measured 300 short deliveries a month.

One more question: if all five are needed, should you buy one unified suite? That is the subject of Chapter 3.

> [!TIP] Write criteria before the demo
> Fix the weights before meeting vendors. After a slick demo everyone quietly raises the weight of the feature just shown.

> [!WARNING] A common mistake
> Setting limits too tight. With 50 alerts every day, nobody reads any of them.

> Source: weighted scoring is common knowledge; the scores are assumptions.

## Exercises and self-check

1. Open stock_count.csv and recompute the accuracy of the three areas in a spreadsheet.
2. An item sells 12 a day, waits 20 days and keeps 40 as safety stock. What is the reorder point?
3. Which system should a coffee shop with 3 branches start with? Use the three-criteria score and state your assumptions.

> [!NOTE] Answers
> Question 1: A 95.0%, B 88.9%, C 66.7%. Question 2: 12 × 20 + 40 = 280 items. Question 3: many answers work; a good one fixes the weights first, gives evidence for each score and changes the weights once.`,N="Debt aging",C="Sorts receivables by days overdue to show whom to call first",D="Follows employees from hiring to leaving with one master file",x="Bullwhip effect",S="Small swings at the customer become large swings upstream",q="Daily demand × waiting days + safety stock",W="Knows which shelf holds goods and directs each step",E="Cycle counting",P="Counting a few dozen codes daily instead of everything at once",I="Exception report",L="Appears only when a figure passes its limit",O="The subledger is always larger",V="Merge by phones as written",R="What reduces the bullwhip effect most?",M="Each level keeps more cushion stock",j="The net stock difference is close to 0, yet customers often receive short orders. Which explanation fits best?",z="The accounting software is broken",F="The warehouse is empty",B="Codes over and codes short cancel out in the total",K="Stock is VND 12 billion, cost of sales VND 6 billion a month, receivables 4 days, payables 30 days. What is the cash cycle (30-day months)?",H="26 days",G="Ask for an order, as the reorder point is 250",_="No alert, as 30 days of sales remain",U="Cut the price to sell faster",X="Weights: benefit 60%, ease 40%. CRM scores 4 and 3; HRM scores 3 and 5. Which ranks higher?",Q="HRM, 3.8 to 3.6",Y="Active, on time, clear division of work, permission asked and personal data hidden.",J="Discussion skills (CLO2)",Z="Clear talk, listening, answers based on observation; everyone speaks.",$="Quality of ideas (CLO1, CLO2)",ee=`> Lesson question: **the firm already has five good programs, so why talk about a sixth called ERP?**

After this lesson, you can explain ERP in one sentence and recognize when a firm should not buy it yet *(CLO1, CLO2)*.

## 1. A one-sentence definition

**ERP (enterprise resource planning)** is a system of modules, from sales, purchasing, warehouse and production to finance and HR, that **share one database**. When the warehouse ships 10 cookers, stock, receivables and the ledger change in the same transaction. It is not a sixth program; it replaces five islands with one continent.

| | Separate programs | ERP |
| :--- | :--- | :--- |
| Data | A copy in each place | One shared copy |
| Process | By department | Across departments |
| Adaptation | Easy to swap one | Must follow the common frame |
| Risk of failure | One department stops | The whole firm may stop |

The last two rows remind us that ERP is not all gain. It asks the firm to **standardize how it works**, which is harder than installing software.

## 2. When do you need it, and when not yet?

Signs to consider it: several answers to one question, closing the books takes over 10 days, staff retype data daily, every new branch means copying everything. Signs to wait: fewer than 10 staff, processes that change monthly, nobody responsible for product codes, or a director who only wants "what others have".

> [!EXAMPLE] Example 1: ERP benefits for Warm Kitchen
> **Fewer short deliveries:** VND 25.2 million a month (Lesson 1.3).
>
> **Less typing:** VND 15.6 million a month (Lesson 1.6).
>
> **Less stock:** from VND 15 to 12 billion with a holding cost of 1.5% a month: 3,000 × 1.5% = VND 45 million.
>
> **Conclusion:** VND 85.8 million a month in total, more than half from stock. This is the benefit **if everything goes to plan**; Lesson 3.4 tests what happens at half.

## 3. Vietnam perspective: Vinamilk

According to MISA AMIS, Vinamilk has used ERP since 2007 and combines products from several vendors: Oracle, SAP for customer relations and Microsoft for reporting. The lesson: even large firms rarely use **one** vendor for everything; what matters is that the parts connect. MISA is itself a software vendor, so look for annual reports as well when you write your essay.

> [!TIP] Ask about an ordinary day
> At an ERP demo, skip the charts. Ask them to run one of your orders end to end, from quote to payment, with your data.

> [!WARNING] A common mistake
> Expecting ERP to "fix" a messy process. It makes the mess run faster and more visibly.

> Source: [MISA AMIS, 31/8/2023, ERP at Vinamilk](https://amis.misa.vn/67089/he-thong-erp-cua-vinamilk/)`,ne=`> Lesson question: **why do some firms wait six months to change one field on the sales screen?**

After this lesson, you can draw the three-tier architecture and count the links in two integration styles *(CLO1, CLO4)*.

## 1. Three tiers

1. **Presentation tier:** browser, phone, till. This is what users see.
2. **Application tier:** business rules, such as "orders over VND 50 million need a manager's approval".
3. **Data tier:** the shared database. Nobody may go straight in and change numbers.

Separate tiers let you change screens without touching data, and every change passes the rules. In cloud ERP the vendor looks after tiers two and three; the firm sets the rules.

## 2. Configure, extend, or change the core

| Way | Example | At upgrade |
| :--- | :--- | :--- |
| **Configure:** choose among built-in options | Turn on approval for large orders | Stays |
| **Extend:** build outside and link by API | A warranty lookup page | Recheck the link |
| **Change the core:** edit the ERP's own code | Change how cost is computed | Redo it, or stay stuck on the old version |

That answers the opening question: the firm changed the core so much that every edit is risky. Today's common advice is to keep a **clean core**: configure first, extend second, and almost never change the core.

## 3. Point to point, or through a hub?

> [!EXAMPLE] Example 2: How many links do six systems need?
> **Point to point:** 6 × (6 - 1) / 2 = 15 links if every system must talk to every other.
>
> **Through an integration hub (middleware):** 6 links, each system joining the hub once.
>
> **Adding a seventh system:** the first way may need 6 more, making 21; the second needs 1 more.
>
> **Conclusion:** with two or three systems direct links are enough. From about five, a hub or an ERP starts to pay off.

There is also **composable ERP**: a small core of finance and stock plus specialist services joined by API. It is flexible but needs someone in the firm who understands integration.

> [!TIP] Ask for a link diagram
> Any set of systems needs one page saying who sends what to whom, how often, and who is told when it breaks. If it does not exist, make it first.

> [!WARNING] A common mistake
> Asking the vendor to "make it just like our old spreadsheet". You pay to keep the very habits that cause errors.

> Source: common knowledge on enterprise software architecture.`,te="Three-tier architecture",oe="Presentation, application, data",se="A hub so that each system connects only once",ae="All costs over the period of use, not just the price",re="What sets ERP apart from a group of separate programs?",ie="Nicer screens",he="It is only for factories",ce="It needs no administrator",le="Sales order, dispatch note, warranty",de="Build a separate page linked by API",ue="Give customers direct database access",me="Which statement about order to cash in an ERP is right?",pe="Accounting must retype the order",fe="Computers that are too old",ye="VND 720 million",we="VND 432 million",ge="VND 300 million",be="400 × 30 × 36 = VND 432,000 thousand, or VND 432 million; plus 288 is 720.",ve="30 months",ke="24 months",Ae="10,400",Te="Pay for what arrived at the agreed price: 190 × 50 = 9,500.",Ne=`> Lesson question: **the network is down for 3 hours on Saturday afternoon. How do eight shops sell?**

After this lesson, you can state the benefits and risks of centralized data and turn availability into money *(CLO1, CLO4)*.

## 1. One place for all

**Centralized data** means every shop, warehouse and office reads and writes one database in one place. Most sales software and ERPs for small and medium firms work this way.

| Gain | Loss |
| :--- | :--- |
| One figure for everyone | A single point of failure: one stop halts the firm |
| Easy rights, backups, upgrades | Depends on the network |
| Few people to run it | Distant sites run slower |
| No synchronizing | One break-in exposes everything |

## 2. Is 99.5% good?

> [!EXAMPLE] Example 3: Turn percent into hours, and hours into money
> **Vendor's promise:** 99.5% availability a month. A 30-day month has 720 hours, so the other 0.5% allows 3.6 hours of downtime.
>
> **One selling hour:** VND 10,000 million / (30 days × 12 hours) = VND 27.8 million of revenue.
>
> **Bad case:** all 3.6 hours fall in opening time: VND 100 million of revenue interrupted, about VND 30 million of gross profit if every customer leaves.
>
> **Conclusion:** 99.9% allows only 0.72 hours. Paying more for it makes sense if the extra price is below the loss avoided.

## 3. Lower the risk and stay centralized

1. **Sell offline:** the till keeps the catalog and a queue of orders locally and sends them when the network returns.
2. **Two network lines** from different providers, plus a phone hotspot as backup.
3. **A standby server** that receives a constant copy and can replace the main one.
4. **A drill:** each quarter cut one shop's network for 20 minutes and see how staff cope.

The answer to the opening question is point 1. Without an offline mode, eight shops write by hand and someone retypes it all that night.

> [!TIP] Read "availability" closely
> Ask whether planned maintenance counts, where it is measured and what you get when it fails. Often it is only part of the monthly fee.

> [!WARNING] A common mistake
> Treating the standby copy as a backup. If someone deletes by mistake, the standby deletes too within seconds. See Lesson 6.4 on backups.

> Source: common knowledge; revenue and opening hours are course assumptions.`,Ce=`> Lesson question: **carrier A delivers well 89% of the time, carrier B only 75%. Should you drop carrier B now?**

After this lesson, you can write a simple query, read its result and compare two groups of different make-up fairly *(CLO2, CLO3)*.

## 1. Four levels of use

**Descriptive** (what happened), **diagnostic** (why), **predictive** (what will happen), **prescriptive** (what to do). Most small firms gain a lot from the first two. **Data mining** uses algorithms to find patterns at level three; courses 079784 and 079781 go further.

## 2. Asking in SQL

The file [deliveries.csv](https://staging-store.vneconomics.com/assets/misy01/deliveries.csv) holds 6,000 online orders of November 2026. An order "passes" when it is **on time and in full** (OTIF, see Lesson 5.5). The query below runs in DuckDB, a free tool:

\`\`\`sql
SELECT carrier,
       COUNT(*) AS orders,
       ROUND(100.0 * AVG(CASE WHEN delivered_date <= promised_date
                               AND qty_delivered = qty_ordered
                              THEN 1 ELSE 0 END), 1) AS otif_pct
FROM 'deliveries.csv'
GROUP BY carrier
ORDER BY otif_pct DESC;
\`\`\`

\`\`\`text
  carrier  orders  otif_pct
  Own van    1800      94.0
Carrier A    2700      89.0
Carrier B    1500      75.0
\`\`\`

Read the query as a sentence: from the delivery file, **group by carrier**, count orders, compute the pass rate, sort from high to low. A PivotTable does the same in a spreadsheet.

## 3. Compare fairly

Before dropping anyone, ask: do both carriers get the same kind of work? Add zone to the grouping (leaving out the own van):

\`\`\`text
  carrier zone  orders  otif_pct
Carrier A  far     700      80.0
Carrier B  far    1200      72.5
Carrier A near    2000      92.2
Carrier B near     300      85.0
\`\`\`

> [!EXAMPLE] Example 6: How much worse is carrier B?
> **In total:** 89.0 - 75.0 = 14 percentage points.
>
> **Different mix:** 80% of carrier B's orders are far, against 26% for carrier A. Far routes are harder for everyone.
>
> **Give B the same mix as A:** (2,000 × 85% + 700 × 72.5%) / 2,700 = 81.8%. The fair gap is 7.2 points.
>
> **Conclusion:** carrier B is still worse on both routes, but by only about half of what the totals suggest. Negotiate on far routes first rather than drop them.

> [!TIP] Always add one more column
> Before concluding from a table, split it by one more dimension: zone, product type, weekday. Speak only if the conclusion still stands.

> [!WARNING] A common mistake
> Letting AI write the query and using the result at once. Check the row total: the three carriers must add up to 6,000 orders. If the total is wrong, every rate is suspect.

> Source: simulated course data; the queries were run in DuckDB 2.0.1.

## Exercises and self-check

1. With 99.8% availability, how many hours of downtime are allowed in a 30-day month?
2. A risk has a 10% yearly chance and a loss of VND 600 million. A measure costing VND 25 million a year cuts the chance to 3%. Is it worth it?
3. Use deliveries.csv to compute the in-full rate (ignoring time) of the three carriers.

> [!NOTE] Answers
> Question 1: 720 × 0.2% = 1.44 hours. Question 2: 60 - 18 - 25 = VND 17 million of net benefit, so yes. Question 3: own van 98.0%, carrier A 96.0%, carrier B 89.6%.`,De="Master data",xe="Data used again and again: customers, products, suppliers, employees",Se="Data warehouse",qe="Combines many sources and keeps history, for analysis only",We="Single point of failure",Ee="CAP theorem",Pe="When contact is lost you must choose consistency or availability",Ie="Segregation of duties",Le="Chance × loss",Oe="A money transfer",Ve="A stronger machine is enough",Re="One must choose consistency or availability",Me="The two jobs compete for resources; a separate warehouse solves this.",je="Data replication",ze="A firm finds that a customer file has leaked and may cause harm. Under Article 23 of Law 91/2025, how soon must it notify the authority?",Fe="VND 20 million",Be="VND 240 million",Ke="One hour: 7,200 / 360 = VND 20 million; 4 hours make 80.",He="A risk has a 5% yearly chance and a loss of VND 2,000 million. A measure cuts the chance to 1%. What is the most worth paying a year?",Ge="VND 100 million",_e="Expected loss falls from 100 to 20, a benefit of VND 80 million.",Ue="0.75 × 90 + 0.25 × 70 = 67.5 + 17.5 = 85.",Xe=`> Lesson question: **a knife set arrives dented. The warehouse, the carrier, the courier and the marketplace all say "not me". Where is the truth?**

After this lesson, you can identify the parties in a flow of goods, tell 1PL to 5PL apart and state the data to exchange *(CLO2, CLO3)*.

## 1. The parties around one order

| Party | Main job | Needs to know | Must report back |
| :--- | :--- | :--- | :--- |
| Warm Kitchen (shipper) | Sell, pack | Order status | Contents, weight |
| Carrier | Pick up, move, deliver | Address, promised time | Scan times, delivery photo |
| Marketplace | Take orders, hold money | Delivered or not | New orders, settlement |
| Receiver | Receive, check | Expected time | Complete, undamaged |
| State bodies | Customs, tax, traffic | Documents | Clearance result |

The answer for the dented box lies at the **handover point**. Each change of hands needs a scan and, for fragile goods, a photo. Whoever accepts without reporting damage is responsible from then on. Without data at the handover, all that is left is argument.

## 2. From 1PL to 5PL

- **1PL:** you do it yourself. Warm Kitchen's own van serves near routes.
- **2PL:** you hire vehicles or storage, such as one truck trip.
- **3PL:** you buy a full service: pick up, store, pack, deliver, collect cash.
- **4PL:** you hire a coordinator who runs several 3PL firms and the information system of the whole chain.
- **5PL:** a loosely defined term, usually a digital platform that pools and optimizes the demand of many chains.

The higher you go, the more physical work you hand over, and the more you **depend on data** to control those who do it for you.

> [!EXAMPLE] Example 2: Each handover loses 2% of the information
> **Data:** an order passes 4 handovers. Each has a 98% chance of a correct, complete scan.
>
> **Sum:** 0.98 × 0.98 × 0.98 × 0.98 = 92.2% of orders have a complete trail. With 4,200 orders sent through outside carriers, about 326 have a broken trail.
>
> **Conclusion:** each link looks fine but the whole chain does not. Removing one handover beats telling everyone to "scan more carefully".

## 3. What to sign with a third party?

Besides price, the contract needs a data annex: scan points, reporting deadlines, file format or API, who owns customer data, deletion at contract end, and a minimum pass rate with its formula. Names, phones and addresses of receivers are personal data, so send only what delivery needs.

> [!TIP] Draw the handover points
> Take one order, mark each change of hands and write beside it who scans, which system receives the data and how fast. The blanks on the drawing are where arguments will start.

> [!WARNING] A common mistake
> Outsourcing and feeling free of responsibility. To the customer, the name on the box is still Warm Kitchen.

> Source: common knowledge on logistics services; the 98% rate is an assumption.`,Qe=`> Lesson question: **far routes: carrier A VND 36 thousand, 80% pass; carrier B VND 30 thousand, 72.5% pass. Which is cheaper?**

After this lesson, you can compute OTIF and true cost per order, and choose a carrier by route *(CLO3, CLO4)*.

## 1. Four measures are enough to start

| Measure | Formula | Warm Kitchen, November |
| :--- | :--- | ---: |
| On time | Orders not later than promised / all orders | 90.0% |
| In full | Orders with full quantity / all orders | 95.0% |
| OTIF | Orders both on time and in full / all orders | 87.0% |
| Cost per order | Total delivery cost / orders | VND 26.4 thousand |

OTIF is **never above** the smaller of the other two, because customers are happy only when both hold. Here 87% means 780 of 6,000 customers did not get what was promised.

## 2. The fee is not the true price

> [!EXAMPLE] Example 5: Add the price of failed orders
> **Data:** each failed order costs VND 120 thousand on average (calls, redelivery, apology discount), as worked out in Chapter 1.
>
> **Far routes:** carrier A: 36 + 20% × 120 = VND 60 thousand. Carrier B: 30 + 27.5% × 120 = VND 63 thousand.
>
> **Near routes:** carrier A: 26 + 7.8% × 120 = VND 35.4 thousand. Carrier B: 22 + 15% × 120 = VND 40 thousand.
>
> **Conclusion:** carrier B is cheaper on the invoice but dearer in reality, on both routes.

> [!EXAMPLE] Example 6: How solid is the conclusion?
> **Question:** at what cost per failed order do the two carriers tie on far routes?
>
> **Sum:** (36 - 30) / (27.5% - 20%) = 6 / 7.5% = 80 thousand VND.
>
> **Conclusion:** if a failed order really costs only VND 60 thousand, carrier B is cheaper again. So measure the VND 120 thousand well before switching, and use the numbers to negotiate: carrier B ties with A once its pass rate reaches 75%.

## 3. A 20-minute weekly meeting

Measures help only when someone acts. Thao holds a fixed meeting with one page of figures and three questions: which measure crossed its limit, what is the biggest cause, who does what before Friday. Limits: if a carrier's OTIF on one route is below 80% for two weeks, call the carrier; below 75%, move some orders away.

Two things to protect. First, **a fixed formula**: carriers count "on time" from their pickup, you count from the promise to the customer, so the two often differ; put the formula in the contract. Second, **enough orders**: carrier B has only 300 near orders, so a few points in one week may be chance.

> [!TIP] Start with the biggest failure
> Among the 780 failed orders, 600 were late. So fix lateness before shortages.

> [!WARNING] A common mistake
> Rewarding "on time" alone. Drivers may scan "delivered" before arriving. Always pair it with a measure the customer confirms.

> Source: simulated course data; the cost per failed order is an assumption.

## Exercises and self-check

1. A van costs a fixed VND 30 million a month and VND 10 thousand per order; outsourcing costs VND 25 thousand per order. Find the break-even point.
2. Of 1,000 orders, 80 are late, 50 are short and 20 are both (counted in both figures). Compute OTIF.
3. Use deliveries.csv to compute OTIF of near and far routes for all three carriers together.

> [!NOTE] Answers
> Question 1: 30,000 / 15 = 2,000 orders a month. Question 2: failed orders are 80 + 50 - 20 = 110, so OTIF is 89%. Question 3: near 92.4%, far 75.3%.`,Ye="External logistics",Je="Inbound from suppliers, outbound to customers, returns",Ze="Internal logistics",$e="Receiving, storing, picking, packing and internal moves",en="Share of orders both on time and in full",nn="Picking from shelves and packing",tn="What does OTIF measure?",on="Days in stock",sn="Scans and photos at each handover",an="A firm manages delivery by chat and notebook. What is the most sensible next step?",rn="Invest in warehouse robots",hn="1,000 orders",cn="2,000 orders",ln="Carrier X: fee VND 20 thousand, 25% of orders fail. Carrier Y: fee VND 28 thousand, 10% fail. Each failure costs VND 100 thousand. Which one?",dn="Carrier X, its fee is VND 8 thousand lower",un="Carrier Y, its true cost is VND 7 thousand lower",mn="Carrier X, its true cost is VND 7 thousand lower",pn="Carrier X: 20 + 25 = VND 45 thousand. Carrier Y: 28 + 10 = VND 38 thousand.",fn="Failed orders: 40 + 30 - 10 = 60; 440 / 500 = 88%.",yn="Little text, suitable charts, titles that state findings.",wn="Timing (CLO3)",gn=`> Lesson question: **one return slip has two items, and one product is returned many times a year. How many tables avoid repetition?**

After this lesson, you can draw a context diagram and an ERD for a small process, and turn the ERD into tables with constraints *(CLO1, CLO2, CLO4)*.

## 1. DFD: where data come from and go

A **data flow diagram (DFD)** has four elements: external entity, process, data store and data flow. Start with a **context diagram**: the whole system is one box, surrounded by those who send to it and receive from it.

\`\`\`text
CUSTOMER -- order code, photo --> [         ] -- refund order --> BANK
CUSTOMER <-- decision, notice --- [ RETURNS ] <- payment result - BANK
CARRIER  -- parcel scan --------> [ SYSTEM  ] -- monthly report -> BOSS
\`\`\`

Then split it into three processes: 1. Intake, 2. Inspection, 3. Refund; and two data stores: orders and return slips. Four rules to check a drawing:

1. Each process needs at least one flow in and one flow out.
2. Data never go straight from store to store, or from an outsider into a store; there is always a process between.
3. A data flow is a noun ("order code"), a process is a verb ("inspect goods").
4. When you split a process, the flows of the detailed view must match the overview.

Unlike BPMN, a DFD shows neither order nor who does what. Use BPMN to talk about work and a DFD to talk about data.

## 2. ERD: from sentences to tables

An **entity relationship diagram (ERD)** describes the things to store and the links between them. An old but good trick: underline the nouns and verbs in the description. "One **order** can have many **return slips**. A slip covers many **products**, and a product appears on many slips."

The last relation is **many-to-many**. A relational database cannot store it directly, so we add a table in the middle: the **return line**. The returns part therefore needs three tables: return, product, return line.

\`\`\`sql
CREATE TABLE product (
  sku TEXT PRIMARY KEY, name TEXT NOT NULL, unit_cost INTEGER);
CREATE TABLE goods_return (
  return_id TEXT PRIMARY KEY, order_id TEXT NOT NULL, return_date DATE);
CREATE TABLE return_line (
  return_id TEXT REFERENCES goods_return(return_id),
  sku       TEXT REFERENCES product(sku),
  qty       INTEGER CHECK (qty > 0),
  reason    TEXT CHECK (reason IN ('damaged','wrong item','changed mind')),
  PRIMARY KEY (return_id, sku));
\`\`\`

> [!EXAMPLE] Example 3: Let the database say "no"
> **Test 1:** enter a line with code K999, which is not in the product table. DuckDB answers: Violates foreign key constraint because key "sku: K999" does not exist in the referenced table.
>
> **Test 2:** enter a quantity of 0. DuckDB answers: CHECK constraint failed on table "return_line".
>
> **Conclusion:** two rules written once block the error on every screen, for every user, even for file imports.

## 3. Avoid repetition

If the product name and cost sat on every return line, renaming one product would mean fixing hundreds of rows, and some would be missed. The short rule of **normalization**: record each fact in **exactly one place** and keep only keys elsewhere. A fair exception: the selling price at purchase should be copied to the order line, because it is a past fact and must not change with the price list.

> [!TIP] A one-minute CRUD table
> Draw a grid: rows are data tables, columns are processes; mark create (C), read (R), update (U), delete (D). A table nobody creates, or that three places create, shows a design problem.

> [!WARNING] A common mistake
> Using a name or phone number as primary key. People change numbers and share names; a system-made code never changes.

> Source: common knowledge on data analysis; the commands were run in DuckDB 2.0.1.`,bn=`> Lesson question: **the server dies at 16:00 and the last backup is from last night. How many receipts must Warm Kitchen retype?**

After this lesson, you can set RPO, RTO and a backup plan, write an incident plan with legal deadlines and make an upgrade calendar *(CLO4, CLO5)*.

## 1. Two questions before buying a disk

- **RPO** (recovery point objective): how much data, measured in time, can you afford to lose?
- **RTO** (recovery time objective): how soon must you be running again?

> [!EXAMPLE] Example 4: Is a nightly backup enough?
> **Data:** 20,000 transactions a month over 30 days, open from 9:00 to 21:00. Each hour has 20,000 / 360 = 55.6 transactions.
>
> **Failure at 16:00, nightly backup:** 7 hours lost, about 389 transactions; retyping at 2 minutes each takes 13 hours of work, provided the paper still exists.
>
> **Hourly backup:** at most about 56 transactions lost, under 2 hours of retyping.
>
> **Conclusion:** an RPO of 1 hour suits sales. Payroll runs once a month, so a daily backup is enough.

## 2. The 3-2-1 rule

Keep **3** copies of data on **2** different kinds of storage, with **1** copy fully separated from the company network. The third copy matters most against ransomware, because attackers often find and destroy connected backups first. And a backup that has **never been restored** is not yet a backup: each quarter Long restores to an empty machine, times it and compares total revenue.

Vietnam perspective: on the morning of 24 March 2024 the broker VNDirect was hit by ransomware. The two stock exchanges cut their links with the firm and allowed reconnection only on 1 April 2024. More than a week without trading through the firm is the price of RTO, before counting reputation.

## 3. A one-page incident plan

| Time | Action | Who |
| :--- | :--- | :--- |
| First 15 minutes | Unplug the network, keep power on, photograph the screen | Whoever finds it |
| 1 hour | Call the emergency list, switch to paper sales | Long |
| 24 hours | Find which data are affected, restore from the separated copy | Long, support firm |
| 72 hours | Notify the authority if leaked personal data may cause harm | Thao |
| 2 weeks | Review without blame, fix the process | Everyone |

## 4. Upgrades: do not wait for failure

Maintenance has four kinds: **corrective**, **adaptive** (laws, operating systems and partners change), **perfective** (users ask for more) and **preventive**. The second asks nobody's permission: by 2026 new laws on cybersecurity and personal data are in force and systems must follow. Thao uses a simple calendar: patches every month, rights review and restore test each quarter, laws and vendor end-of-support dates every half year, and once a year the question "what to replace, what to drop".

> [!TIP] Print the plan
> When the server is locked, so is the plan stored on it. The same goes for the emergency phone numbers.

> [!WARNING] A common mistake
> Paying the ransom and trusting everything will return. Nothing guarantees that the key works or that data are not sold. Report to the authorities and restore from the separated copy.

> Source: [Nha dau tu, 2024: exchanges let VNDirect reconnect (in Vietnamese)](https://nhadautu.vn/hose-va-hnx-cho-phep-vndirect-ket-noi-tro-lai-d84792.html); [VietTimes, 2024: the VNDirect incident was ransomware (in Vietnamese)](https://viettimes.vn/ong-nguyen-tu-quang-su-co-vndirect-do-ma-doc-tong-tien-post173942.html); the 3-2-1 rule is common knowledge.`,vn="What does a diamond show in BPMN?",kn="A task",An="What is a foreign key for?",Tn="If the code does not exist in the other table, the database refuses.",Nn="Create a return slip in no more than 3 minutes",Cn="The interface must be beautiful",Dn="The system must be really fast",xn="Write all courses in one cell",Sn="Merge the two tables",qn="Add an enrollment table in between",Wn="A many-to-many relation is split by a middle table with two foreign keys.",En="Connected copies can be encrypted at the same time.",Pn="1.25%",In="An upgrade costs VND 24 million once and VND 1 million a month and saves VND 4 million a month. What is the payback?",Ln="5 months",On=`> **AI use level: AI-1 (AI-assisted).** Your group may use AI to go over concepts, draft queries or formulas and check spelling. The survey, diagrams, figures, arguments and wording must be your own. At the end state: which tools you used, for what, and what you checked and changed.

## Requirements

A final group paper written from week 7 to week 10. Write an essay of **3,000 to 4,000 words** *(CLO1, CLO2, CLO3, CLO4, CLO5)*. Choose **one** of three topics:

- **Topic 1:** Analyze the information system of a real firm in Viet Nam and propose an improvement to one process.
- **Topic 2:** A full ERP or small linked systems? Compare them for one specific firm over a three-year total cost.
- **Topic 3:** Information systems for the logistics of a retailer: from the warehouse to the customer.

**Suggested structure:**

1. **Introduction (10%):** the firm, the question, who must decide and by when.
2. **Present state (30%):** component diagram, a BPMN with exceptions, working and waiting times, a map of current systems.
3. **Design (25%):** requirements with acceptance criteria, a DFD or ERD, a rights table with segregated duties.
4. **Choice (20%):** two options, one of them a process change only; three-year cost, payback and a bad case.
5. **Rollout and conclusion (15%):** road map, training, backups, personal data duties, limits of the work, and 80 words from each member on what to learn next.

**Sources:** at least six in APA 7, including one textbook from the syllabus and one source on rules in force. Figures from interviews need the date and the role of the person, not the real name.

**Individual contribution:** attach a table of who did which part and for how many hours, signed by all. The syllabus grades the group as one; the table helps the lecturer adjust when contributions differ widely.

> [!TIP] Keep to one process and finish it
> One measured process is worth more than five described in passing. Finish the ten-point checklist in Lesson 6.5 before you submit.

> [!WARNING] Copying the vendor's brochure
> "A comprehensive, optimal solution" is not analysis. Every benefit needs a number, a source or an observation.`,Vn="Five balanced parts with clear links.",Rn="A present state surveyed by the group, a BPMN with exceptions, a correct DFD or ERD, segregated duties, requirements with acceptance criteria.",Mn="Argument (CLO2, CLO4)",jn="A workable proposal with training, backups, personal data duties, upgrade dates and a learning plan from each member.",zn="Only software and computers",Fn="Which system handles employee records, attendance and pay?",Bn="HRM covers staff; CRM customers; SCM the supply chain; TMS transport.",Kn="WMS is the warehouse management system.",Hn="Each department has its own database",Gn="Departments share data and processes",_n="Enter once and every related module sees it.",Un="Which data should be protected first because one wrong row affects many transactions?",Xn="Shop photos",Qn="An old receipt",Yn="Master data are reused in every transaction.",Jn="A wholesale customer with overdue debt can still order. Which two systems should be linked?",Zn="WMS and HRM",$n="TMS and WMS",et="Sales must see debt from the finance system before taking an order.",nt="Purchase order, receipt and invoice must match before payment.",tt="Carrier X has 75% OTIF and mostly far routes; carrier Y has 89% and mostly near routes. What comes first?",ot="A different mix of orders makes totals misleading.",st="Fix the process first; here the fix is even free.",at="Wait until it breaks",rt="In a rights table, who should not approve a refund?",it="The chief accountant",ht='An advertisement promises "AI automates your whole warehouse". What should you ask first?',ct="Point-to-point links: 6 systems, one link per pair. How many links?",lt="Number of pairs: 6 × 5 / 2 = 15.",dt="6.7 months",ut="2.5%",mt="Reorder point: 12 sold a day, 10 days of waiting, safety stock 40. At what level do you order?",pt="Own van, VND 3 million cheaper",ft="Own van, VND 15 million cheaper",yt="The two are equal",wt="A 99.9% availability promise over 30 days allows how much downtime at most?",gt="A risk has a 6% yearly chance and a loss of VND 1,000 million. A measure cuts it to 1% and costs VND 30 million a year. What is the net benefit?",bt="VND 50 million",vt="60 - 10 - 30 = VND 20 million.",kt="VNEconomics Editorial Board",At={"1peiu27ypsq":`## 1. What will this course help you do?

After the course you can **walk into a business, draw how its data move, point out the bottleneck and propose a system with clear cost, benefit and risk**. You will understand FRM, HRM, CRM, SCM, WMS, ERP and TMS by the problems they solve, not by feature lists.

The course follows the syllabus **Management Information Systems (075399)** of the Digital Economics program, 3 credits, **150 hours**: 30 hours of theory, 30 of practice and 90 of self-study, spread here over 10 weeks. The syllabus asks for no earlier course. You only need to know spreadsheets; the few SQL queries are given for you to read and rerun.

**Books in the syllabus:**

- Pham Thi Thanh Hong (2022), *Management Information Systems* (in Vietnamese), Bach Khoa Publishing House, Ha Noi (main textbook).
- Laudon and Laudon (2022), *Management Information Systems: Managing the Digital Firm*, Pearson. The syllabus also lists the 2018 edition of the same book.
- Tran Thi Song Minh (ed.), Truong Van Tu, Cao Dinh Thi (2019), *Management Information Systems* (in Vietnamese), National Economics University.

The lessons, examples and questions here were **written by our editors** from public sources named in each lesson, and do not copy the books. Where they differ, follow your textbook and lecturer.

**Added to the syllabus:** its goals mention survey and functional analysis but no chapter covers them, so Chapter 6 is written as five practice lessons: survey, BPMN, DFD and ERD, operations and incidents, the project. The course also adds total cost of ownership, cybersecurity and personal data law, AI in business systems, and one shared dataset. Laws and figures were checked up to 27 December 2026 and keep changing, so look them up again before use.

## 2. How should you study each lesson?

1. **Answer the lesson question** in one minute, before you look at anything else.
2. **Watch the video** and note one new thing and one thing to check. The videos come from outside channels, some of them in English.
3. **Read the lesson and redo the sums** with a calculator or spreadsheet. Change one number and see whether the conclusion still stands.
4. **Use the flashcards** right after the lesson, then after one day and after four days.
5. **Take the quiz.** Below 70%, read the explanations and try again.

**10 weeks of 15 hours each:** Chapter 1 in week 1; Chapter 2 in weeks 2 and 3; Chapter 3 in week 4; Chapter 4 in week 5; Chapter 5 in week 6; Chapter 6 from week 7 to week 10, matching the 60 practice hours in the syllabus. Discussion in week 3, presentation in week 6, essay in week 10.

## 3. Assessment

| Component in the syllabus | Weight | On this platform |
| :--- | :---: | :--- |
| Group work | 30% | Assignment 1 |
| Group presentation | 20% | Assignment 2 |
| Final essay (group) | 50% | Assignment 3 |

Your total **on this platform** has three parts: assignments 60%, quizzes 20% and lesson completion 20%. If you take this course at the university, your lecturer decides the official grade. Under the syllabus, missing **more than 20%** of the classes bars you from the final assessment, and the pass mark is 4.0 out of 10. The open course certificate also needs at least 80% of the lessons and a score of 4.0.

## 4. Four rules for practice

- **No payment needed.** Spreadsheets, DuckDB, bpmn.io and draw.io can all be used for free.
- **Ask permission before a survey**, hide personal data and send the business a summary afterwards.
- **Process first, software second.** Always consider the option of buying nothing.
- **Say what you do not know.** Mark which figures were measured and which were estimated.`,"1z9fq906hi":`**Warm Kitchen** is a fictional kitchenware company used throughout the course. All numbers were simulated by computer or assumed by our editors for practice and belong to no real business. Money in the files is in **thousand VND**.

## 1. Three data files

| File | Rows | One row is | Used in lesson |
| :--- | ---: | :--- | :---: |
| [deliveries.csv](https://staging-store.vneconomics.com/assets/misy01/deliveries.csv) | 6,000 | One online order of November 2026 | 1.3, 4.6, 5.1 - 5.5 |
| [stock_count.csv](https://staging-store.vneconomics.com/assets/misy01/stock_count.csv) | 500 | One product counted again in the warehouse | 2.6 |
| [customers_raw.csv](https://staging-store.vneconomics.com/assets/misy01/customers_raw.csv) | 60 | One uncleaned customer record | 2.4 |

Click a file name to download it, then open it in a spreadsheet. Names and phone numbers in customers_raw.csv are made up. For SQL, install DuckDB (free) and try this in the folder with the files:

\`\`\`sql
SELECT carrier, zone, COUNT(*) AS orders, SUM(fee) AS total_fee
FROM 'deliveries.csv'
GROUP BY carrier, zone
ORDER BY carrier, zone;
\`\`\`

## 2. Data dictionary

| Column | Meaning | Example |
| :--- | :--- | :--- |
| order_id, order_date | Order code, order date | N0001, 2026-11-01 |
| zone | Near or far route | near, far |
| carrier | Who delivers: own van, carrier A, carrier B | Own van, Carrier A |
| promised_date, delivered_date | Promised date, actual date | 2026-11-03 |
| qty_ordered, qty_delivered | Quantity ordered, delivered | 2, 2 |
| fee | Fee of the order, thousand VND | 26 |
| system_qty, counted_qty | Quantity in the system, quantity counted | 40, 38 |
| area, unit_cost | Warehouse area; cost of one item, thousand VND | A, 120 |
| record_id, full_name, phone, source | Record code, full name, phone, where it was created | POS, Online |

**Conventions:** on time when delivered_date is not later than promised_date; in full when the two quantity columns are equal; OTIF when both hold.

## 3. The known numbers

Check all your work and every AI answer against these tables.

| Carrier | Orders | On time | In full | OTIF | Total fees (thousand VND) |
| :--- | ---: | ---: | ---: | ---: | ---: |
| Own van | 1,800 | 1,728 | 1,764 | 94.0% | 14,400 |
| Carrier A | 2,700 | 2,484 | 2,592 | 89.0% | 77,200 |
| Carrier B | 1,500 | 1,188 | 1,344 | 75.0% | 42,600 |
| **Total** | **6,000** | **5,400** | **5,700** | **87.0%** | **134,200** |

| Area | Counted | Match | Accuracy |
| :---: | ---: | ---: | ---: |
| A | 200 | 190 | 95.0% |
| B | 180 | 160 | 88.9% |
| C | 120 | 80 | 66.7% |
| **Total** | **500** | **430** | **86.0%** |

The file customers_raw.csv has 60 records but only 48 different people when you compare the last 9 digits of the phone.

## 4. Formula sheet

| Name | Formula | Lesson |
| :--- | :--- | :---: |
| Point-to-point links | n × (n - 1) / 2 | 3.2 |
| Reorder point | Daily sales × days of waiting + safety stock | 2.5 |
| Total cost of ownership | One-off cost + monthly cost × months | 3.4 |
| Payback | One-off cost / (monthly benefit - monthly cost) | 3.4 |
| Allowed downtime | Total hours × (1 - availability) | 4.3 |
| Expected loss | Chance × loss | 4.5 |
| Own-van break-even | Fixed cost / (outside fee - variable cost per order) | 5.4 |
| True cost per order | Fee + failure rate × cost of a failed order | 5.5 |
| Time efficiency | Working time / total elapsed time | 6.2 |`,gg2wi4lft9:e,s9tn2qb6cv:n,"2463i16fcau":`> Lesson question: **from the same receipt, why does the cashier need every item while Thao needs only one line?**

After this lesson, you can describe a system in four steps and match system types to management levels *(CLO1, CLO2)*.

## 1. Four steps and a feedback loop

1. **Input:** the cashier scans a barcode, a customer clicks to order.
2. **Processing:** compute the bill, reduce stock, record revenue.
3. **Output:** a receipt for the customer, a picking order for the warehouse, a revenue line for accounting.
4. **Feedback:** when stock drops below the minimum, the system asks for a reorder. Output comes back to steer the work.

Without feedback a system only records. With feedback it helps you **control**.

## 2. Four types by management level

| Type | Users | Question answered | At Warm Kitchen |
| :--- | :--- | :--- | :--- |
| **TPS**: transaction processing | Cashiers, warehouse staff | Has order N0001 been delivered? | Point of sale |
| **MIS**: management reports | Department heads | What share was late this week? | Weekly warehouse report |
| **DSS**: decision support | Managers, analysts | What if we change carriers? | Scenario spreadsheet |
| **ESS**: executive support | Top management | Should we open a northern warehouse? | Thao's overview screen |

The types form layers: TPS creates detailed data, MIS sums them up, DSS tests assumptions, ESS adds outside information. **If the TPS base is wrong, every layer above is wrong.** Today one product often covers several types, but the question "for whom, answering what?" still matters.

> [!EXAMPLE] Example 2: One Warm Kitchen day in four layers
> **TPS:** November has 6,000 online orders and 14,000 shop receipts, 20,000 transactions in all.
>
> **MIS:** summed up, the average is VND 500 thousand per transaction and revenue is VND 10 billion.
>
> **DSS:** if online orders grow 10% at the same value, revenue rises by 600 × 500 = VND 300,000 thousand, or VND 300 million.
>
> **Conclusion:** each layer answers a different question from the same data.

> [!TIP] Work backwards from the decision
> Before designing a report, ask its reader: "What did you decide last week, and which number was missing?" The answer tells you whether to build an MIS or a DSS.

> [!WARNING] A common mistake
> Handing the director 40 pages of transactions. The higher the level, the shorter the information and the more it must be compared with a target.

> Source: common knowledge on types of information systems; Warm Kitchen figures are simulated.`,e8sy6mtxmo:t,"2fkf6l1x6ta":`> Lesson question: **once you rent cloud software, what is still your responsibility?**

After this lesson, you can tell IaaS, PaaS and SaaS apart and compare the three-year cost of two infrastructure options *(CLO1, CLO4)*.

## 1. Layers of infrastructure

**IT infrastructure** is the base every application stands on: user devices, networks, servers, storage, operating systems and database systems. Users rarely notice it until the network fails at rush hour.

Firms used to buy everything themselves, called **on-premises**. **Cloud computing** rents each layer over the network and you pay for what you use:

| Kind | Provider handles | You handle | Example |
| :--- | :--- | :--- | :--- |
| **IaaS**: rent machines | Servers, network, storage | Operating system, apps, data | A virtual server for a website |
| **PaaS**: rent a platform | Plus operating system, database | Apps, data | Where developers deploy an app |
| **SaaS**: rent software | Almost all the technology | Users, rights, data, process | Accounting software paid monthly |

Look at the column "You handle": whatever you rent, **data, accounts and process stay your job**. This is called shared responsibility.

> [!EXAMPLE] Example 4: Three years, two options
> **Buy:** server and network gear VND 250 million, power and room VND 3 million a month, a part-time administrator VND 10 million a month.
>
> **Sum:** 250 + (3 + 10) × 36 = 718 million VND.
>
> **Rent virtual servers:** VND 12 million a month, plus VND 4 million a month for administration: (12 + 4) × 36 = VND 576 million.
>
> **Conclusion:** renting is VND 142 million cheaper over three years and avoids paying VND 250 million at once. Run long and steadily enough, buying can win, so always state the number of years. (Prices are assumptions for practice.)

## 2. Which criteria to use?

Besides money, ask: does the load swing by season, can you sell when the network is down, must data stay in the country, and is there anyone skilled to look after servers? Warm Kitchen sells three times as much in the month before Tet, so the cloud fits: rent more for a few weeks, then give it back. Many firms go **hybrid**: tills keep a local copy so shops can sell offline, while reports run in the cloud.

> [!TIP] Three questions for a SaaS vendor
> Can I export all my data myself in an open format? In which country is it stored? When I stop, how long is it kept and how is it deleted? Put the answers in the contract.

> [!WARNING] A common mistake
> Thinking "in the cloud means safe". Many cloud leaks you read about involve the customer's own settings or passwords.

> Source: common knowledge on cloud computing; prices are assumptions of this course.`,"57bwk2r11c":`> Lesson question: **a customer changes phone number, so why must four files be edited, with one still missed?**

After this lesson, you can design three small tables with correct keys and explain why each fact should be stored once *(CLO1, CLO2)*.

## 1. Store each fact once

A **database** is an organized set of data shared by many people and programs. A **database management system (DBMS)** is the software that looks after it: who may read, who may change, what happens when two people edit at once. The most common kind is **relational**: data sit in tables linked by keys.

| Table | Primary key | Other columns | Foreign key |
| :--- | :--- | :--- | :--- |
| customers | customer_id | full_name, phone | |
| orders | order_id | order_date, status | customer_id |
| order_lines | order_id + sku | qty, price | order_id, sku |
| products | sku | name, unit_cost | |

A **primary key** identifies exactly one row. A **foreign key** points to the primary key of another table. The phone number lives only in customers, so one change corrects every order. One customer has many orders and one order has many lines: these are **one-to-many** relationships.

> [!EXAMPLE] Example 5: Four files or four tables?
> **Now:** customer phone numbers sit in the sales, delivery, warranty and care files. Each month 150 customers change details, and each edit takes 2 minutes per file.
>
> **Sum:** 150 × 4 × 2 = 1,200 minutes, or 20 hours. With one shared table: 150 × 2 = 300 minutes, or 5 hours.
>
> **The bigger gain:** no more drivers calling an old number because the delivery file was missed.
>
> **Conclusion:** storing a fact once saves hours and removes contradictions.

## 2. How does a spreadsheet differ from a database?

- **Checks on entry:** a database refuses an order for a customer who does not exist. A spreadsheet accepts whatever you type.
- **Many users:** a database handles thousands of transactions at once without overwriting.
- **Complete transactions:** selling one pot means reducing stock and adding money; either both happen or neither does.
- **Rights and logs:** you know who changed what and when.

Spreadsheets are still great for trial analysis and scenarios. Signs that you need a database: three or more people entering data, two or more files that must agree, or money and goods involved.

> [!TIP] Codes before names
> Names of customers and products can repeat or change. Use a meaningless code that is never reused as the primary key.

> [!WARNING] A common mistake
> Using the phone number as the customer key. When it changes the history is lost, and two family members sharing a phone become one.

> Source: common knowledge on relational databases.`,"1o146cb4yrz":`> Lesson question: **every vendor says its product "has AI". How do you know what is worth the money?**

After this lesson, you can judge a new technology with four questions and state the limits of AI agents *(CLO1, CLO5)*.

## 1. Four groups of technology entering firms

| Technology | What it does | When it fits |
| :--- | :--- | :--- |
| Barcode, RFID | Identify goods; RFID reads many items at once without seeing the label | Barcode: almost always. RFID: costly goods, frequent counts |
| Internet of Things (IoT) | Sensors send temperature or location | Cold stores, fleets |
| API | Lets two programs talk | When someone retypes data |
| AI agents | Carries out several steps toward a goal within given rights | Repeated, rule-based work where errors can be undone |

## 2. What do the 2026 figures say?

Gartner forecast on 24 February 2026 that by 2027, 62% of cloud ERP spending will go to solutions with AI, up from 14% in 2024. That is a **forecast of spending**, not proof of results. A February 2026 survey of 142 members by ASUG, the American SAP user group, found 41% piloting AI, 24% deploying it and only 10% using it across the whole company.

> [!EXAMPLE] Example 6: Four questions before spending
> **Proposal:** an AI agent that reads supplier delivery notes and enters them into stock, VND 9 million a month.
>
> **1. Which work gets lighter?** 300 documents a day at 2 minutes each, or 10 hours a day. Over 26 days at VND 60 thousand an hour that is VND 15,600 thousand, or VND 15.6 million a month.
>
> **2. What if it is wrong?** if 30% of notes still need checking, only 70% is saved, or VND 10.9 million.
>
> **3. Is there a cheaper way?** ask the three largest suppliers for structured files or an API link.
>
> **4. Who is responsible?** the warehouse head still confirms every receipt.
>
> **Conclusion:** only VND 1.9 million a month is left, which is not attractive enough. Try question 3 first.

## 3. Outlook: three near-certainties

- **Systems will connect more.** E-invoices, electronic labor contracts, customs declarations: government bodies increasingly receive data straight from business software.
- **Software ages.** Mainstream support for SAP ECC, a widely used older ERP, ends at the end of 2027. Every system needs an upgrade plan from the day it is bought.
- **Clean data come before AI.** An AI agent facing 38 products with two barcodes is as confused as a person.

> [!TIP] Read tech ads like food labels
> Look for three lines: who measured, on how many, and when. If all three are missing, it is a sales pitch.

> [!WARNING] A common mistake
> Giving an AI agent the right to change stock and to pay on week one. Start with read-only, then proposals, and only later action.

> Source: [Gartner, 24/2/2026](https://www.gartner.com/en/newsroom/press-releases/2026-02-24-gartner-predicts-embedded-ai-in-cloud-erp-applications-will-drive-a-30-percent-faster-financial-close-by-2028); [CIO, 12/5/2026, ASUG survey](https://www.cio.com/article/4170434/sap-customers-say-migration-is-eating-their-budgets-and-ai-is-next-in-line.html); [Crowe, 17/4/2026, SAP ECC support dates](https://www.crowe.com/id/insights/sap-ecc-support-ends-in-2027-what-leaders-should-do)

## Exercises and self-check

1. Classify as TPS, MIS, DSS or ESS: weekly revenue by shop; the scanner at the till; a "what if we cut prices 10%" spreadsheet.
2. Buying costs VND 180 million up front and VND 5 million a month; renting costs VND 11 million a month. After how many months are the two equal?
3. Draw the five components of your university library's lending system and name the weakest link.

> [!NOTE] Answers
> Question 1: MIS, TPS, DSS. Question 2: 180 / (11 - 5) = 30 months; beyond 30 months buying is cheaper, provided nothing needs replacing. Question 3: a good answer names a person for each component and gives one piece of evidence for the weak link.`,o02tb4yrg7:o,"1rt754epjtx":"Data are raw records; information is processed and means something to a user","1ayblzuvhd3":"Five components of an information system","267w90af8xv":"People, processes, data, software, hardware and networks",luzn1x6cfj:s,"12xnwjbqj6j":'Decision support system, used to test "what if"',"1vvb1xzrz4r":"Software rented online; data, accounts and process remain your job","1nnskobirs3":"Primary key","1elnthex2ih":"The column that identifies exactly one row","1qnganllswi":"Foreign key",enmtmma8vv:a,a3l2iy301:r,"1l8aiy023cq":"Feedback","1b7bwwj6h58":"Output that comes back to steer the work, such as a reorder alert","1llu73krdjx":"Which one is information rather than raw data?","1vfojrq0cam":"K042, 3 items, 14:05","1f2xn5n1y5j":"A list of barcodes just scanned","29wdookp4yz":"K042 sold twice as much this week as last week","4xbi06xgrt":"A file of scan times","1jcdm4hupvw":"Information is processed, compared and meaningful to a decision maker.",xbnk3vs8zq:i,"21td93t4v0d":"A TPS handles daily transactions; the others reuse its data.",yetu7z0zr0:h,z1n1ty64j4:c,"1zhqsrl9qm":"Process","1drrgdmk3tn":"Software","2a7jl5po25t":"Network","2gi8umr7oaf":"The technology is enough; the fault is that nobody has to use it.",orqmbon3ou:l,"44ze1sdbrc":"Replacing server disks","1otfj3gcuv1":"Updating the server operating system","6585yrcqe2":"Paying the data center's power bill","19yc0ndizwh":"Closing the account of someone who has left","14ns843yrse":"Users, rights, data and process are always the customer's job.","1ubv3arel86":"Why should a phone number not be the primary key of the customer table?",jcbl22vaso:d,"8twem3hjxn":"Because databases cannot store digits","26ye8932uzi":"Because the key must be a name","19r4t9gm6u7":"Because it can change or be shared","2amghmw3078":"A primary key must be stable and unique; phone numbers guarantee neither.","180nwun6l9f":"Buying costs VND 240 million up front plus VND 6 million a month; renting costs VND 14 million a month. Over 24 months, which is cheaper and by how much?",n7k5zoci3g:u,mju9znsr7x:m,"48u16kp6hy":"Renting, by VND 48 million",m77spqx7ws:p,viw1otnp2u:f,"1g1iu5zhffv":"A firm has 4,000 orders; errors fall from 5% to 2% and each costs VND 150 thousand. How much is saved a month?","1d5469q247v":"VND 18 million","2ee74e12e74":"VND 12 million",lbncbs3hk3:y,"1q31m47d59h":"VND 3 million","1tpko53m218":"A 3% cut of 4,000 is 120 errors; 120 × 150 = VND 18,000 thousand.","17lwy0licif":"A vendor offers an AI agent that approves and pays suppliers by itself. What is the most sensible first step?",vvsusilb2j:w,"1n4iebtdou5":"Let it read and propose while an authorized person approves payment",gdxv3qiadq:g,"1q80xh2a13":"Drop the document check",gcne6xoa9c:b,la1co3yjud:v,"69duh5qb6z":`> Lesson question: **the report shows a profit, so why is there not enough cash for salaries at month end?**

After this lesson, you can read a debt aging table, compute the cash cycle and say where FRM gets its data *(CLO2, CLO3)*.

## 1. What does FRM do?

**Financial resource management (FRM)** covers general accounting, receivables and payables, cash and bank, assets and budgets. At its center is the **general ledger**. Each area has its own **subledger**: the receivables subledger lists each customer, the general ledger only the total. The two must agree to the last dong.

Accounting should not be where data are typed. When systems connect well, delivering an order creates the entries for revenue, cost and receivables by itself. Nga moves from typing to **checking exceptions**.

## 2. Debt aging: whom to call today?

> [!EXAMPLE] Example 2: VND 900 million owed by wholesale customers
> **Data:** not yet due VND 540 million; overdue under 30 days VND 216 million; overdue over 30 days VND 144 million. The firm's experience: losses of 1%, 5% and 25%.
>
> **Sum:** 540 × 1% + 216 × 5% + 144 × 25% = 5.4 + 10.8 + 36 = 52.2 million VND at risk.
>
> **Conclusion:** 16% of the debt causes 69% of the likely loss. A good FRM gives this list to the sales team every morning, not at quarter end.

## 3. Profitable but short of cash

Warm Kitchen holds VND 15 billion of stock, has a cost of sales of VND 7 billion a month, receivables of VND 0.9 billion on revenue of VND 10 billion a month, and payables of VND 5.6 billion. The **cash cycle** is days of stock plus days of receivables minus days of payables (30 days a month):

- Stock: 15 / 7 × 30 = 64.3 days.
- Receivables: 0.9 / 10 × 30 = 2.7 days.
- Payables: 5.6 / 7 × 30 = 24 days.
- Cycle: 64.3 + 2.7 - 24 = 43 days.

Each dong spent on goods takes 43 days to return. To find cash for salaries, look in the **warehouse**, not the accounting room. This is why FRM must connect with WMS and SCM.

## 4. Connected to the tax office

Since 1 July 2026, e-invoices and electronic documents follow Decree 254/2026/ND-CP and Circular 91/2026/TT-BTC. According to Crowe Vietnam's summary, sellers using coded invoices from cash registers send data to the tax office the same day; after a system failure they may issue invoices within 3 working days of the repair. So the till, accounting and the tax portal now form one chain: ask vendors about this link before asking about screens.

> [!TIP] Close fast by matching daily
> Match three totals every day: money by the till, money in the bank, revenue in the ledger. A gap of 1 day is easier to trace than a gap of 30 days.

> [!WARNING] A common mistake
> Letting one person create suppliers, approve purchases and pay. Every program can separate these rights; the fault is that nobody sets them. See Lesson 4.5.

> Source: [Crowe Vietnam, 22/7/2026, e-invoices under Decree 254/2026](https://www.crowe.com/vn/vi-vn/news/e-invoices-and-electronic-documents-from-1-july-2026)`,"2x9lwuy7jq":`> Lesson question: **with 120 people, payroll takes four days a month. Can software cut that to one morning?**

After this lesson, you can list the functions of an HRM system, compute the cost of turnover and state what must be done with employee data *(CLO2, CLO5)*.

## 1. One file, six stages

A **human resource management (HRM)** system follows a person from application to departure: **recruiting, onboarding, attendance, pay, training and review, leaving**. The key is one master file. When it says "left on day 1", software accounts must close, pay must stop and the warehouse card must be returned. Three tasks in three departments are easily missed.

> [!EXAMPLE] Example 3: One warehouse worker's pay
> **Data:** pay of VND 9,360 thousand for 26 working days, 24 days worked, 10 hours of weekday overtime. A day has 8 hours.
>
> **Sum:** one day is 9,360 / 26 = 360; one hour is 360 / 8 = 45. Regular pay 24 × 360 = 8,640. Weekday overtime is paid at 150% at least: 10 × 45 × 1.5 = 675. Total VND 9,315 thousand before insurance and tax.
>
> **Conclusion:** the formula is easy; the input is hard. If hours come from the attendance device, 120 payslips take minutes and the rest of the time goes to exceptions.

## 2. The figure managers need: turnover

Last year 30 people left Warm Kitchen. Turnover is 30 / 120 = 25%. Hiring and coaching one newcomer costs about VND 8 million, so VND 240 million a year is lost, not counting newcomers' picking errors. HRM linked with WMS may show that area C, with the most errors, also has the most new staff. That is a **lead to check**, not yet a cause.

## 3. Electronic labor contracts

Decree 337/2025/ND-CP, in force from 1 January 2026, governs electronic labor contracts. According to the legal site Thu vien Phap luat, companies are **not required** to use them. According to MISA, Resolution 44/2026/NQ-CP moved the deadline for the national platform to 15 December 2026, and from 1 January 2027 new electronic contracts must meet the decree's conditions. If the firm plans to sign contracts in its HRM software, ask whether the vendor is connected to the platform.

> [!TIP] The leaving-day checklist
> Set up a checklist in the HRM that starts when someone leaves: close accounts, collect equipment, hand over customers, settle pay. One person signs each item.

> [!WARNING] A common mistake
> Keeping the payroll and copies of everyone's ID cards in a shared folder. These are personal data: only those who need them may open them, and each opening should be logged.

> Source: [Thu vien Phap luat, 27/12/2025](https://thuvienphapluat.vn/ma-so-thue/phap-luat-thue/tu-172026-co-bat-buoc-su-dung-hop-dong-lao-dong-dien-tu-khong-217561.html); [MISA AMIS, 5/11/2026, electronic labor contract platform](https://amis.misa.vn/259639/nen-tang-hop-dong-lao-dong-dien-tu/)`,"1ne8kuiunli":`> Lesson question: **there are 60 customer files, but how many people are there really?**

After this lesson, you can merge duplicates correctly, read a sales funnel and connect CRM with other systems *(CLO2, CLO3)*.

## 1. CRM has three parts

- **Operational:** records calls, quotes, appointments and warranty requests.
- **Analytical:** groups customers, computes value, predicts who may leave.
- **Collaborative:** lets shops, online and delivery see one history.

Customers do not care which software you use. They only get annoyed when they must tell the story a third time.

## 2. Merging duplicates

Open [customers_raw.csv](https://staging-store.vneconomics.com/assets/misy01/customers_raw.csv): 60 rows from the tills and the online channel. One person may appear with or without accents, in capitals, and with the phone written in four ways.

> [!EXAMPLE] Example 4: Three ways to merge, three results
> **Way 1, compare phones as written:** 60 different numbers, nobody merged.
>
> **Way 2, strip accents and case, then compare names:** 24 names left. Too much: two people with the same name become one.
>
> **Way 3, remove spaces and dots, keep the last 9 digits of the phone:** 48 customers left. 12 files are duplicates, or 20% of the rows.
>
> **Conclusion:** standardize before matching, and choose the key least likely to repeat. Before a final merge, have a person review pairs whose names differ.

## 3. The wholesale funnel

Last quarter Warm Kitchen had 200 wholesale inquiries, 80 quotes and 20 contracts averaging VND 30 million, VND 600 million in all. The quote rate is 40% and the signing rate after a quote is 25%. CRM shows it takes 3 days on average from inquiry to quote, because salespeople must phone the warehouse about stock. If CRM were linked to WMS and quotes went out the same day, suppose 100 people got quotes at the same signing rate: 25 contracts, or VND 750 million.

> [!TIP] Record why deals are lost
> Add one required field with four choices: price, delivery time, out of stock, unreachable. After a quarter this field is worth more than any chart.

> [!WARNING] A common mistake
> Collecting everything "just in case". Under the Law on Personal Data Protection, collect only what serves the purpose you told the customer. Data you never collect cannot leak.

> Source: [Law 91/2025/QH15, Thu vien Phap luat (in Vietnamese)](https://thuvienphapluat.vn/van-ban/Bo-may-hanh-chinh/Luat-Bao-ve-du-lieu-ca-nhan-2025-so-91-2025-QH15-625628.aspx); the customer file is simulated.`,vx4ujdfo3g:k,ylv6ip0yqc:A,ir6npm4yyy:T,"15z58l34iip":"Financial resource management: ledger, receivables and payables, cash, budgets","71p29rfz2f":"Cash cycle","162nrr4j8db":"Days of stock + days of receivables - days of payables",z15jibrw3z:N,gut049s0oo:C,e4zt8cgyp3:D,"2aj38riduus":"Records, analyzes and shares customer relations in one file",ic4o4pidh5:x,mqa9b6jtly:S,"18u9847zc0n":"Reorder point",yceb2znide:q,h1unc2mfts:W,fsuzn03srq:E,icjutk9xnm:P,sc0q17p04h:I,rn25a4d6dj:L,"1z1zax6d2cu":"Which system tells a worker which shelf to go to?","1emc6ad36wm":"A WMS manages locations and directs each step in the warehouse.","28c1804jh5y":"How must the receivables subledger relate to the general ledger?","1r51wonb7a5":"The subledger total equals the ledger figure",pclm4lszl2:O,"1p1su8to9iy":"They are independent and need no comparison","1z4s47zztsz":"The ledger lists only overdue customers","4kc91xt9qa":"The ledger keeps the total and the subledger each customer; a gap means an error.","7ijoiurmly":"A customer file has phones in several styles and many people sharing names. Which merge is best?","29uxs5xefcl":"Merge by names without accents","47jh7tvz57":"Standardize phones, then merge by phone",aox0po5124:V,"289yl3mvudc":"Delete every row without accents","2sf2h555up":"Standardizing first lets different styles of one number match; names often repeat.",r6r5spvyst:R,m9u1dpy46u:M,"1o7b60maojo":"Larger, rarer orders","24304732z16":"Bigger promotions","2blfh5wbp6a":"Every level sees real sales","1tl34hp7dfj":"Swings grow because each level sees only the orders of the one below.",s1386x40tz:j,qrvmfsak45:z,"1i98k1kf81j":"Customers count wrongly",tz1cykwdzh:F,g5carpwd2a:B,"1ofezcbgmyr":"Look at total deviation and the share of matching codes, not only the net.",q8krbsiq6d:K,"2eald3iktf7":"94 days",yzzsv6sazr:H,"15govx5kuq7":"34 days","1cyytnvfwi6":"60 days","38dpj2bloa":"Stock is 12 / 6 × 30 = 60 days; 60 + 4 - 30 = 34.","2eenjthadt7":"An item sells 8 a day, waits 25 days and keeps 50 as safety stock. There are 240 left. What should the system do?",prb8l6j06l:G,cicnnsy436:_,"17yicov3ba":"Alert only at 50 items",ma6xla5ubz:U,"1d469j2ql8y":"8 × 25 + 50 = 250, and only 240 are left.",xr2c86jbsn:X,"1sf66mb1x42":"CRM, 3.6 to 3.4",gncsqxwyi:Q,"1a9vq366udi":"Equal, both 3.5","275sye25xdd":"CRM, 3.8 to 3.6","3dic7vkbzu":"CRM = 2.4 + 1.2 = 3.6; HRM = 1.8 + 2.0 = 3.8.","21xjxkdfap1":"A worker earns VND 7,800 thousand for 26 days, works them all plus 8 hours of weekday overtime at 150%. What is the total (8-hour days)?","2cwybahyqaq":"VND 8,100 thousand","1797zklwtc9":"VND 11,700 thousand","2aufibix8qi":"VND 8,250 thousand","20ptbt8u43k":"VND 7,950 thousand","1lfv282r8po":"One hour is 7,800 / 26 / 8 = 37.5; overtime 8 × 37.5 × 1.5 = 450; plus 7,800 is 8,250.","1gtcp88ese":`> **AI use level: AI-1 (AI-assisted).** Your group may use AI to go over concepts, suggest interview questions and check spelling. The diagrams, measured times and judgments must be your own, from the firm you met. At the end state: which tools you used, for what, and what you checked and changed.

## Requirements

Groups of 4 to 5, starting in week 1, discussed in class in week 3. Topic: **"Which systems does one order pass through?"** in a real business your group can visit: an eatery, a shop, a small workshop *(CLO1, CLO2, CLO4)*:

1. **Ask permission and make an appointment.** Explain the study purpose and ask what you may note and photograph. Use a made-up name if they prefer.
2. **Draw the component diagram** as in Lesson 1.3: people, process, data, software, hardware and network, with data arrows and the person responsible.
3. **Follow one order** from the customer's request to the money in the books. Note every retyping and time at least five rounds.
4. **Place the software in use** on the map of FRM, HRM, CRM, SCM, WMS and MIS from Chapter 2. For each empty box, say how the job is done now.
5. **A 20-minute class discussion:** 8 minutes to present, 12 to answer. The listening group must name one bottleneck the presenters missed and one data risk.

**What to submit:** a file of 4 to 6 pages with the component diagram, the order's journey, the timing table, the system map, a task list, and the questions received with your answers. If you cannot find a firm, use Warm Kitchen and the three data files in the Overview. Page counts are suggestions of the open course; at the university follow your lecturer.

> [!TIP] Ask about the last time
> "When did an order last go wrong, and what happened?" gives you more than "what is the process here?"

> [!WARNING] Exposing customer data in photos
> Hide names, phone numbers and addresses before using a photo. They are personal data of people who never agreed.`,"1183cvfshej":"Attitude and participation (CLO4)",jmfzatiqvr:Y,i3qtg5i830:J,r5f348aj1t:Z,zskrlup69c:$,"27s0616qit5":"A diagram with all five components, a timed order journey, a correct system map, a bottleneck shown with evidence.",n0w9esfcgn:ee,vds1bwb8ed:ne,"1iizzsr16wu":`> Lesson question: **the warehouse clicks "delivered" once, so why do the books change in four places?**

After this lesson, you can follow an order through two integrated processes and find gaps with a three-way match *(CLO2, CLO4)*.

## 1. Order to cash

A wholesale customer buys 10 cookers at VND 800 thousand each, costing VND 560 thousand (tax left out). The table shows the data each step creates:

| Step | Who clicks | Stock | Ledger (thousand VND) |
| :--- | :--- | :--- | :--- |
| Order taken | Sales | 10 reserved | Nothing yet |
| Delivery | Warehouse | 10 fewer | Cost of sales +5,600; stock -5,600 |
| Invoice | System | | Receivables +8,000; revenue +8,000 |
| Payment | Bank notice | | Cash +8,000; receivables -8,000 |

The gross profit of VND 2,400 thousand appears as soon as the order is delivered and invoiced, not at month end. Nobody in accounting retypes a word. This process is often called **order to cash (O2C)**.

## 2. Procure to pay

The other direction is **procure to pay (P2P)**: request, purchase order, receipt, supplier invoice, payment. Its most important control is the **three-way match**: purchase order, goods receipt and invoice must agree on quantity and price before the system allows payment.

> [!EXAMPLE] Example 3: How much of this invoice should be paid?
> **Purchase order:** 100 pans × 250 = VND 25,000 thousand.
>
> **Goods receipt:** the warehouse counted 96 pans.
>
> **Invoice:** 100 pans × 255 = VND 25,500 thousand.
>
> **The system blocks it:** the right amount is 96 × 250 = VND 24,000 thousand, 1,500 below the invoice: 1,020 from 4 missing pans at the invoice price and 480 from a price VND 5 thousand higher on 96 pans.
>
> **Conclusion:** one automatic check keeps VND 1.5 million without anyone having to remember.

## 3. Integration also brings new risks

When everything is linked, one typing error travels far. Enter 5,600 instead of 560 as a unit cost and every later order shows a loss. So integrated systems need three layers of protection: checks on entry (cost may not exceed price), approval for master data changes, and daily exception reports.

> [!TIP] Draw one order on a big sheet
> Draw four columns: sales, warehouse, accounting, bank. Follow one order from left to right. Wherever someone copies by hand, integration is needed.

> [!WARNING] A common mistake
> Allowing "temporary approval" when the three documents disagree, then forgetting. If you must pay, record the gap as a task with an owner and a deadline.

> Source: common knowledge on business processes; figures are assumed and entries simplified for learning.`,"1fzvs2p4nug":`> Lesson question: **the quote is only VND 600 thousand per user per month, so why does the final bill exceed VND one billion?**

After this lesson, you can compute total cost of ownership and payback, and test the case where only half the benefit arrives *(CLO2, CLO4)*.

## 1. Four groups of options

- **Cloud ERP paid monthly:** quick start, little capital, but you follow a ready frame.
- **On-premises ERP:** more control, but needs people and servers.
- **Open-source ERP:** no license fee; you pay for setup and upkeep.
- **Build your own or combine programs:** fits very special work; the risk is depending on a few people.

## 2. Total cost of ownership (TCO)

The list price is only the visible part. The table is for Warm Kitchen with 40 users over 36 months, in million VND (assumed prices):

| Item | Cloud | On-premises |
| :--- | ---: | ---: |
| License or subscription | 864 | 700 |
| Servers | 0 | 250 |
| Implementation | 400 | 600 |
| Links, data transfer, training | 220 | 220 |
| Maintenance, 18% of license a year | 0 | 378 |
| Half an IT employee | 0 | 360 |
| **Three-year total** | **1,484** | **2,508** |

The subscription is only 58% of the cloud option. The items most often forgotten are data transfer, training and your own staff's time.

> [!EXAMPLE] Example 4: How long to pay back?
> **One-off cost:** 400 + 220 = 620 million VND. Subscription: VND 24 million a month.
>
> **On plan:** net benefit 85.8 - 24 = VND 61.8 million a month; 620 / 61.8 = 10 months.
>
> **Only half:** 42.9 - 24 = VND 18.9 million a month; 620 / 18.9 = 32.8 months, nearly three years.
>
> **Conclusion:** benefits halve but payback more than triples, because the subscription is still due in full. Always present both cases.

## 3. Four items for the contract

1. Scope written as processes, not as module names.
2. Measurable acceptance, such as "50 sample orders run correctly end to end".
3. A cap on price increases at renewal.
4. The right to get all data back at the end.

Vendor deadlines cost money too. According to Crowe, mainstream support for SAP ECC stops at the end of 2027; extending it from 2028 to 2030 costs 2% more. An ASUG survey finds 56% of customers live on or moving to S/4HANA, and 61% call budget their biggest challenge.

> [!TIP] Call their past customers
> Ask for three customers of your size and trade: how late, how far over budget, and what would they leave out next time? The third question tells you the most.

> [!WARNING] A common mistake
> Choosing the package with the most features. Unused features still need learning, access rights and upgrades.

> Source: [Crowe, 17/4/2026](https://www.crowe.com/id/insights/sap-ecc-support-ends-in-2027-what-leaders-should-do); [CIO, 12/5/2026](https://www.cio.com/article/4170434/sap-customers-say-migration-is-eating-their-budgets-and-ai-is-next-in-line.html); prices in the table are course assumptions.`,"1kcbfky2fpu":`> Lesson question: **Hershey, a large American candy maker, had money and experts. Why could it not deliver candy for Halloween in 1999?**

After this lesson, you can draw up a six-stage plan and choose a switchover that fits the risk *(CLO4, CLO5)*.

## 1. Six stages

| Stage | Required result | Weeks (Warm Kitchen) |
| :--- | :--- | :---: |
| 1. Preparation | Measurable goals, a sponsor with authority | 1 - 3 |
| 2. Process design | New processes, list of gaps | 4 - 9 |
| 3. Configuration and links | System running on sample data | 8 - 16 |
| 4. Data cleaning and transfer | Codes, customers and stock reconciled | 6 - 20 |
| 5. Testing and training | 50 sample orders correct, users trained | 16 - 22 |
| 6. Go-live and support | Support on duty, a way back | 23 - 30 |

Two points stand out: data cleaning starts in week 6 and lasts longest, and stage 6 does not end on go-live day.

## 2. Three ways to switch over

- **Big bang:** the whole firm switches in one day. Fast and cheap, but any failure hits everyone.
- **Phased:** warehouse first, finance later, or branch by branch. Safer, but old and new need temporary links.
- **Parallel:** run both and compare. Safest, but staff work double, so keep it to a few weeks.

> [!EXAMPLE] Example 5: Hershey, 1999
> **What happened:** the company switched to new systems just before its peak season. About USD 100 million of orders went unfilled and quarterly profit fell about 19%.
>
> **The candy was in stock:** the problem lay in the flow of information between orders, warehouse and delivery, the subject of Lesson 3.3.
>
> **For Warm Kitchen:** the peak is the month before Tet. Starting in March puts week 23 around August, leaving months to fix things. Starting in July means going live in December: not advisable.
>
> **Conclusion:** the go-live date is a business decision, not a technical one.

## 3. The 2026 figures

Panorama Consulting's 2026 ERP report surveyed 170 organizations with data from January 2025 to January 2026: 30.0% went over budget and 22.3% ran late; the median project took 9 months. Among those over budget the top causes were unplanned technology purchases (54.9%) and growing scope (51.0%). Among late projects the top cause was internal, such as governance and resistance (57.9%), while vendor delay was only 15.8%.

Read with care: the causes are shares of the small troubled groups, the sample leans toward multinationals, and Panorama sells ERP consulting. Still, the message is sensible: **most of the risk is on your own side**.

## 4. People are the critical path

People resist new systems for three common reasons: they do not know why it is changing, they fear their mistakes will show, and they must learn after hours. Warm Kitchen picks one **guide** per department, involves them in the design, cuts their daily work by 20% during two months of testing, and posts one problem fixed by feedback each week.

> [!TIP] Write the way back in advance
> Before go-live write down which condition sends you back to the old system, who decides and within how many hours. Nobody thinks clearly at midnight.

> [!WARNING] A common mistake
> Cutting training to meet the date. Two weeks saved are paid back with months of staff returning to private spreadsheets.

> Source: [Portal da Reforma Tributaria, 19/12/2026, summary of the Panorama report (in Portuguese)](https://www.reformatributaria.com/tecnologia/estudo-com-170-organizacoes-aponta-que-30-dos-projetos-de-erp-ficaram-acima-do-orcamento/); [ERP Research, implementation failures (figures from press reports)](https://www.erpresearch.com/en-us/erp-implementation-failure-case-studies?hsLang=en-us)

## Exercises and self-check

1. How many links at most do eight systems need point to point? And through a hub?
2. Software costs VND 500 thousand per user per month for 25 users, with one-off costs of VND 210 million. Compute the 36-month total.
3. Choose a switchover style for a university changing its course registration software and explain in three sentences.

> [!NOTE] Answers
> Question 1: 8 × 7 / 2 = 28 links; 8 through a hub. Question 2: 500 × 25 × 36 = VND 450,000 thousand, or VND 450 million, plus 210 is VND 660 million. Question 3: a phased switch is one answer, with one faculty in the summer term, away from the main registration week.`,"27oiftsvd4k":"Many business modules sharing one database",mhxscn6gs3:te,bo2n891iiq:oe,"25rt60tcawj":"Clean core","2c4u5dk230f":"Configure and extend outside, almost never edit the original code",cy5p3tbkeu:se,"208lm09id3o":"From order, delivery and invoice to payment received","2fdmt4xxqzf":"Three-way match","1n5aqmk66g5":"Compare purchase order, receipt and invoice before paying",zlfbwt1bdl:ae,"18wkmd8htgf":"The whole firm switches to the new system at once","1k8zavou66u":"Scope creep","1vosub53285":"Requests that keep growing after sign-off, causing overruns and delay",w90wuia5mo:re,"2db8k4jxnoi":"Its modules share one database",h1w0kud7i0:ie,c4ry3klts9:he,v60afa443:ce,"1wqpabjiyor":"Shared data let one transaction update every department at once.","1q17jb82org":"Which documents does a three-way match compare?","1vv6fmo8s8x":"Quote, contract, receipt","1xmuxbihzuq":"Payroll, attendance, ledger",qsco6jqjvg:le,"1g9ejg36zza":"Purchase order, goods receipt, invoice","27yiyez4ejj":"Payment is allowed only when quantity and price agree in all three.","24ry3ipvirz":"A firm wants a warranty lookup page yet easy ERP upgrades. What should it do?","1p4bsa6e99p":"Edit the ERP's original code",mxqihwe1ep:de,ldg9gxiu9o:ue,"7c1bm0xujf":"Stop upgrading the ERP","21ybk3psh56":"Extending outside keeps the core clean, so upgrades do not break it.",jlk6rxrei:me,pt907syio7:pe,"11ai13uk70x":"Stock falls when the customer pays","2w2dojs90q":"Delivery reduces stock and records the cost","21p6bm8g59c":"Revenue appears only after the yearly close","3t35qdtfzb":"Each business step creates its own entries.","1dk4py5ozjd":"In Panorama's 2026 survey, what was the top cause of late ERP projects?","210zdpf5v3e":"Vendor delay",r6zwe874y6:fe,"1tpjhgoltpu":"No Internet connection","2fibrtsl30u":"Internal issues such as governance and resistance","1666iuqv1zh":"Internal issues were named by 57.9% of the late group, vendor delay by only 15.8%.","1tfkg5xv74l":"Software costs VND 400 thousand per user per month, 30 users, one-off costs of VND 288 million. What is the 36-month total?",ekjqvgk9mc:ye,xi3i99wch0:we,jppkgn4h6f:ge,"21ulmz707v4":"VND 576 million",de09a5urrg:be,"9wepv1pasf":"A project costs VND 480 million once plus VND 20 million a month and brings VND 60 million a month. If only 60% of the benefit arrives, how long is the payback?","1mtvm9qw2n":"12 months",j8mr0b95ql:ve,"1tpq54sjlff":"8 months",id7bvofgys:ke,"1gd7czfwpid":"60 × 60% = 36; less the subscription leaves 16; 480 / 16 = 30 months.","21uwfkhpy6i":"The order is 200 units at VND 50 thousand; 190 arrived; the invoice says 200 at 52. What is the right payment (thousand VND)?",ejskm2mgd2:Ae,"1ozegrajcnv":"10,000","26gt4xnuoa4":"9,500","6gkspxtgz5":"9,880",y7npqjtrme:Te,"15whonow9xl":`> Lesson question: **how much data does Warm Kitchen have, and in which part does one wrong row spoil thousands?**

After this lesson, you can make an inventory of data sources and point out the master data that need an owner *(CLO1, CLO4)*.

## 1. Four ways to classify

| By | Kinds | Example at Warm Kitchen |
| :--- | :--- | :--- |
| Origin | Internal, external | Receipts; exchange rates, weather forecasts |
| Shape | Structured, semi-structured, unstructured | Order table; files sent by API; photos of broken goods |
| Rhythm | In batches, real time | Bank file each morning; warehouse scanner |
| Role | Master, transaction, reference | Product codes; orders; list of provinces |

The last row matters most to managers. **Master data** describe things used again and again: customers, products, suppliers, employees. **Transaction data** record events and point to master data. **Reference data** are standard lists that rarely change, such as units of measure.

> [!EXAMPLE] Example 1: How far does one wrong row spread?
> **A wrong transaction:** one order says 3 instead of 2: it affects 1 order.
>
> **Wrong master data:** the product table says a knife set has 6 pieces instead of 4. With 250 sets sold this month the system subtracts 1,500 pieces while 1,000 left. A gap of 500 pieces and no single order is "wrong".
>
> **Conclusion:** protect master data first: the fewest rows with the widest effect.

## 2. Who looks after master data?

The rule: **each kind of master data has one place of creation and one responsible person**. Other systems receive copies and do not edit them.

| Master data | Created in | Owner | Check on creation |
| :--- | :--- | :--- | :--- |
| Products | Warehouse | Binh | One barcode, one code |
| Customers | CRM | Sales lead | Search by standardized phone before adding |
| Suppliers | Purchasing | Nga approves | Tax code, bank account |

> [!TIP] A one-page inventory
> List each source on one line: name, contents, owner, refresh time, any personal data. Most small firms have 10 to 20 lines, and there is always one that nobody claims.

> [!WARNING] A common mistake
> Letting anyone create product codes "to be quick". That is how 38 Warm Kitchen products ended up with two barcodes.

> Source: common knowledge on data management.`,"2s42fu05s":`> Lesson question: **ERP already holds all the data, so why add a data warehouse?**

After this lesson, you can tell an operational database from a data warehouse and agree on the definition of a measure *(CLO1, CLO4)*.

## 1. Two opposite needs

| | Operational database | Data warehouse |
| :--- | :--- | :--- |
| Serves | Single transactions | Analysis over years |
| Operations | Constant writes and edits | Mostly reads, scheduled loads |
| History | Current state | Keeps past states |
| Source | One application | Many systems combined |

Running a five-year report on the sales system at rush hour can freeze the tills. A separate warehouse keeps the two apart. Four features are often named: **subject-oriented, integrated, time-based and stable** (once loaded, not edited at will).

Data travel by **ETL**: extract from sources, transform to clean and unify, load into the warehouse. The Business Intelligence course (079784) on this platform goes deep into star schemas and OLAP; here we focus on the management question.

## 2. What does "revenue" mean?

> [!EXAMPLE] Example 2: Three departments, three numbers, all correct
> **Marketing:** all online orders placed in November: VND 3,000 million.
>
> **Warehouse:** minus cancelled orders of VND 120 million, VND 2,880 million delivered.
>
> **Accounting:** minus returns of VND 60 million, VND 2,820 million of net revenue.
>
> **Conclusion:** the gap of VND 180 million, or 6%, is no machine error. A data warehouse forces the firm to give the three figures three **different names** and to write the formulas in a data dictionary.

Agreeing on definitions takes one uncomfortable meeting and saves every meeting after it. A manager should chair it, not a programmer, because it decides how the firm sees itself.

## 3. Does a small firm need one?

Not with a single source. Start small: each night export two or three systems into a separate read-only database with just three fact tables: sales, stock and deliveries. The part serving one department is a **data mart**. Grow when there is a real question, not when there is spare storage.

> [!TIP] A ten-line dictionary
> Define your ten most used measures: name, formula, source, approver. Print the page and pin it in the meeting room.

> [!WARNING] A common mistake
> Loading dirty data and promising to "clean it later". A wrong report on a nice screen is even more convincing than a wrong one on paper.

> Source: common knowledge on data warehouses; the three departments' figures are assumed.`,p5pqxyiygd:Ne,"1lis2zmhd1a":`> Lesson question: **exactly one pot is left. Two shops sell it within the same minute. Who is wrong?**

After this lesson, you can explain replication and partitioning and choose the right level of consistency for each kind of data *(CLO1, CLO4)*.

## 1. Two ways to split

- **Replication:** several places hold the same data. Reads are fast and one failure does not stop you, but the copies must be kept alike.
- **Partitioning:** each place holds one part, such as south and north. Each part is small and fast, but a "whole country" question must gather them.

The two often go together. Firms distribute data for three reasons: **distance** (customers in many countries), **capacity** (one machine is not enough) and **rules** (data must stay in the territory). Warm Kitchen faces none yet, so centralized is right; opening a Ha Noi warehouse and selling to Cambodia would change that.

## 2. The trade-off when contact is lost

When the link between two places breaks, a system has only two choices. Either **stop taking orders** in one place so figures stay right (consistency first), or **keep serving** and accept that the two differ for a while (availability first). No software escapes this choice; that is what the **CAP theorem** says.

| Data | Put first | Why |
| :--- | :--- | :--- |
| Balances, payments | Consistency | One error costs money |
| Items nearly sold out | Consistency | Double sales mean apologies |
| Items well in stock | Availability | A few off does no harm |
| Photos, descriptions | Availability | A few minutes late is fine |

> [!EXAMPLE] Example 4: Syncing every 15 minutes: how many double sales?
> **Data:** 80 times a month a product is down to its last 1 unit. Long's count: in 15% of cases another place also sells it before the next sync.
>
> **Sum:** 80 × 15% = 12 double sales; each costs VND 120 thousand to handle, or VND 1,440 thousand a month.
>
> **A cheap fix:** when stock falls below 3, the online channel stops selling that code until the next sync.
>
> **Conclusion:** you need not sync everything instantly; just take care with items about to run out.

## 3. How much safer are two places?

If each data center is available 99.5% of the time and they **fail independently**, the chance that both are down is 0.5% × 0.5% = 0.0025%, about 1.1 minutes a month instead of 3.6 hours. Beware of "independently": two centers sharing one network provider, one faulty update or one admin password can fail together.

> [!TIP] Ask "how late is still fine?"
> Ask it for every kind of data. Most answers are minutes or a day, and that makes the system much cheaper.

> [!WARNING] A common mistake
> Choosing a distributed design because famous firms use one. They have hundreds of engineers to keep it running; you have Long.

> Source: common knowledge on distributed databases; the 15% rate is an assumption.`,"1hzb6d3fyqo":`> Lesson question: **a warehouse worker left three months ago and can still log in. Who should have known first?**

After this lesson, you can make a rights table with separated duties, price a risk and state two legal duties *(CLO1, CLO4, CLO5)*.

## 1. Three goals

- **Confidentiality:** only authorized people can see it.
- **Integrity:** no unauthorized changes, and you know who changed what.
- **Availability:** it is there when needed.

The goals sometimes pull apart: lock too tightly and the warehouse cannot work, open too widely and data leak. The balancing tool is **role-based access control (RBAC)**: give rights to roles, then assign people to roles.

| Role | Add supplier | Raise order | Receive | Pay | See pay |
| :--- | :---: | :---: | :---: | :---: | :---: |
| Purchasing | | ✓ | | | |
| Warehouse | | | ✓ | | |
| Payments clerk | | | | ✓ | |
| Chief accountant | ✓ | | | | ✓ |

No role has two ticks inside the purchasing process. This is **segregation of duties**: fraud needs at least two people to agree.

Note that the chief accountant adds suppliers and also sees pay. This is acceptable because the two belong to different processes.

## 2. What is a risk worth?

> [!EXAMPLE] Example 5: Is VND 45 million a year worth it?
> **Risk:** ransomware locks the data. Long estimates an 8% chance a year and a loss of VND 1,500 million from lost sales, recovery and customers. Expected loss: 1,500 × 8% = VND 120 million.
>
> **Measures:** two-step login, separate backups, training; VND 45 million a year, assumed to cut the chance to 2%, an expected VND 30 million.
>
> **Sum:** 120 - 30 - 45 = 45 million VND of net benefit a year.
>
> **Conclusion:** do it. The probabilities are estimates; try 4% instead of 8%: 60 - 30 - 45 = -15, no longer worthwhile. State the assumption so the boss can judge.

## 3. Vietnam perspective: figures and law

According to VTV on 18 June 2026, more than 52% of the organizations surveyed reported damage from cyber incidents in 2025, a year with about 552,000 attacks (the article gives no sample size). Dau tu newspaper on 4 March 2026 cites the Ministry of Public Security: organizations and firms lost VND 18,900 billion from 2020 to 2025.

Two laws to know. The **Law on Cybersecurity 116/2025/QH15**, in force since 1 July 2026, merges and replaces two older laws; information systems fall into five levels by the harm an incident would cause (Article 8). The **Law on Personal Data Protection 91/2025/QH15**: when a violation that may harm data subjects is found, the controller must notify the competent authority within 72 hours of discovery (Article 23).

> [!TIP] Review rights each quarter
> Print the open accounts and compare them with the HRM staff list. Close any account without an owner the same day and ask later.

> [!WARNING] A common mistake
> A whole shift sharing the account "kho01". When something happens the log says only that "kho01" did it, and nobody is responsible.

> Source: [VTV, 18/6/2026 (in Vietnamese)](https://vtv.vn/52-doanh-nghiep-viet-chiu-thiet-hai-vi-tan-cong-mang-100260618155019022.htm); [Dau tu, 4/3/2026 (in Vietnamese)](https://baodautu.vn/doanh-nghiep-thiet-hai-18900-ty-dong-do-tan-cong-mang-tren-90-to-chuc-co-ma-doc-nam-vung-d538345.html); [Thu vien Phap luat, 5 levels of information systems (in Vietnamese)](https://thuvienphapluat.vn/hoi-dap-phap-luat/co-may-cap-do-he-thong-thong-tin-tu-172026-138080672.html); [Rajah & Tann, Law 116/2025](https://www.rajahtannasia.com/viewpoints/law-on-cybersecurity-comes-into-operation-on-1-july-2026-establishing-a-unified-legal-framework-on-cybersecurity-and-network-information-security-in-vietnam/)`,ioi1micpx3:Ce,uoenuq4a21:De,qq9u5vg50g:xe,pqd6c2v9nx:Se,wkx4xza7td:qe,"1s31kscmk88":"Extract, transform, load",v7qlr8n7ma:We,"1n3j51fras1":"One failure that stops the whole system","2d40m0h34n9":"Replication","1lz60c73zhg":"Several places hold the same data","496a31hi05":"Partitioning","1xrmk13ejta":"Each place holds one part of the data",xudu4sg5ke:Ee,xkadd2ya11:Pe,"1m84njna7di":"Give rights to roles, then assign people to roles",gevxys0sz7:Ie,"13qh4bowo96":"No one person completes a whole money process","2ajf1wzyujd":"Expected loss",fvxqdipwf9:Le,"16uystnkql":"Which is master data?","29hh3dqlgfo":"The product list","6d1gpghefm":"A sales receipt","2ek1xr7h2fh":"A warehouse scan",u51dt8ne78:Oe,"1mph6who9gq":"The product list is reused in every transaction; the other three are transactions.","28o4gt55ulu":"What does the CAP theorem say when two sites lose contact?","2forplrn8yy":"Data delete themselves",rbr5aioasf:Ve,"92dh5gxnca":"The two sites always stay equal",k9ktqoipec:Re,"195s9y4glf4":"Either stop taking orders to keep figures right, or keep serving and accept a gap.","28k17w529fr":"Why avoid multi-year reports on the sales database at rush hour?","1n6tzgqe3e2":"The report will always be wrong","1ux5ixrzzsv":"It can slow down selling","1umsylyooj0":"The law forbids it","1ptldsrdrt5":"Old data disappear",kjd9fx7v7v:Me,"178qkh81zap":"One employee both creates suppliers and approves payment. Which principle is broken?",nqlqybgejk:je,"29d6l0cu04f":"Data partitioning","25lazvwiwww":"When one person closes a money process, fraud needs no accomplice.",eowmf6gppm:ze,"1z26gjg8mi3":"30 days after a complaint","1pqxjdwcz3h":"No notice is needed","29ic7z7s9xi":"At quarter end","23z3eh2nsfu":"Within 72 hours of discovery","1wvr0oqjzui":"The clock starts at discovery, so someone must be on duty with a ready process.","2by7js74wg4":"Revenue is VND 7,200 million a month over 30 days of 12 hours. The system stops for 4 selling hours. How much revenue is interrupted?","19o85erieqr":"VND 80 million",y2fsqi1iig:Fe,"25qxjgmedbe":"VND 40 million",asg02v2tv5:Be,v4jjprc6gz:Ke,lzmpd7p6o5:He,y22ao5c48g:Ge,"1dsdbqmayzj":"VND 2,000 million",hf0vq439cf:_e,"289jo4asoq4":"Carrier X passes 90% on near routes and 70% on far ones. If 25% of orders are far, what is the overall rate?","2bf1x9ox7t9":"87.5%",ii6037jnxg:Ue,"2ffmbpggklh":`> Lesson question: **the customer pays VND 25 thousand for delivery. What does an order really cost Warm Kitchen?**

After this lesson, you can define logistics, list its cost items and compute the cost per order *(CLO3)*.

## 1. The concept

**Logistics** is planning, carrying out and controlling the flow of goods, information and related services from origin to consumption so as to meet the customer's needs. It is one part of the **supply chain**: the supply chain also covers buying, making and relations between firms; logistics handles where goods sit and how they move.

Practitioners speak of seven rights: right product, quantity, condition, place, time, customer and cost. Note that **each "right" needs a piece of data**. Without standard product codes there is no right product; without clean addresses there is no right place.

## 2. What does one order cost?

> [!EXAMPLE] Example 1: Cost of delivering 6,000 orders in November
> **Data:** fees in deliveries.csv: VND 134.2 million (own van 14.4, carrier A 77.2, carrier B 42.6). Outside the file is the van's fixed cost: VND 24 million for driver, lease and parking.
>
> **Sum:** (134.2 + 24) / 6,000 = 158.2 / 6,000 = 26.4 thousand VND per order, or 5.3% of the average order value of VND 500 thousand.
>
> **Still missing:** warehouse wages, boxes and tape, money tied up in stock, damage, redelivery. Lesson 5.5 works out the redelivery part.
>
> **Conclusion:** the fee customers pay does not even cover transport. The figure in one system is rarely the whole cost.

| Cost group | Includes | Data are in |
| :--- | :--- | :--- |
| Transport | Fees, fuel, drivers | TMS, carrier invoices |
| Warehousing | Rent, wages, power | WMS, HRM, FRM |
| Inventory | Capital, damage, obsolescence | ERP |
| Order handling | Packing, service, returns | OMS, CRM |

## 3. Vietnam perspective: what share of the economy does logistics cost?

According to Tap chi Cong Thuong of 22 September 2026, logistics costs in Viet Nam are about 16% to 17% of GDP; in 2014 they were above 20%. On the World Bank's **Logistics Performance Index (LPI)**, Viet Nam scored 3.3 in 2023, rank 43 of 139. Decision 2229/QD-TTg of 9 October 2025 sets targets for 2035: costs down to 12% to 15% of GDP and a place in the LPI top 40.

The Warm Kitchen figure and the national one cannot be compared directly: 5.3% is transport over order value, while 16% is all logistics cost over GDP. Always ask what the denominator is.

> [!TIP] Start from one order
> Pick a real order, follow it from placement to receipt and note every cost and every touch. One such afternoon teaches more than a thick report.

> [!WARNING] A common mistake
> Thinking logistics is only delivery. Goods sitting still in the warehouse cost money too.

> Source: [Tap chi Cong Thuong, 22/9/2026 (in Vietnamese)](https://tapchicongthuong.vn/toi-uu-hoa-chi-phi-logistics--tao-dong-luc-thuc-day-xuat-khau-552033.htm); [Ha Noi Moi, 22/12/2026 (in Vietnamese)](https://hanoimoi.vn/tao-dot-pha-de-nganh-logistics-tro-thanh-dong-luc-tang-truong-1771876.html)`,c97b2wny5p:Xe,"19f5pm9lpsw":`> Lesson question: **the carrier collects at 16:00. The warehouse finishes picking at 16:20. Whose fault is the late order?**

After this lesson, you can tell external from internal logistics, compute picking productivity and show where the two affect each other *(CLO2, CLO3)*.

## 1. The warehouse door is the border

| | External | Internal |
| :--- | :--- | :--- |
| Covers | Inbound from suppliers, outbound to customers, returns | Receive, put away, pick, pack, move between warehouse and shops |
| Who controls | Many firms | You |
| Systems | TMS, carrier portals | WMS, scanners |
| Uncertainty | Traffic, weather, storms | Misplaced goods, short staff |
| Improve by | Contracts, partners, combined trips | Rearranging, standard steps |

Some texts place transport between a firm's own sites under external logistics. That is fine as long as one report uses one convention and says so.

## 2. How far does a picker walk?

> [!EXAMPLE] Example 3: Move best sellers near the door
> **Data:** 200 online orders a day. One order now takes 9 minutes, 5 of them walking. WMS data show 20% of products make up 70% of picks, yet they are scattered everywhere.
>
> **Change:** bring that 20% to shelves near the packing table. A test of 30 orders: walking falls to 3 minutes, the total to 7.
>
> **Sum:** 200 × 2 / 60 = 6.7 hours of work saved a day; total work falls from 30 hours to 23.3.
>
> **Conclusion:** nothing was bought, only existing data were used. More important: picking ends early and the carrier makes the 16:00 trip.

Placing goods by sales is the ABC grouping you met in the WMS part of Chapter 2. Repeat it each quarter, because best sellers before Tet differ sharply from those after.

## 3. The two halves pull on each other

- **Inside affects outside:** late picking misses the trip; wrong weight changes the fee; a missed scan leaves the customer blind.
- **Outside affects inside:** a container two days early leaves no space; heavy rain sends returns back all at once.

So both halves must share **one timeline**: order cut-off, picking done, carrier arrival. Binh and carrier A agree that orders placed before 14:00 leave the same day. That figure must appear on the website, in the WMS and in the contract alike.

> [!TIP] Fix the inside first
> The inside is under your control, cheap and shows results in weeks. Clean figures also make talks with carriers easier.

> [!WARNING] A common mistake
> Blaming the carrier for every delay without checking the real handover time. Only the scan log shows where an order got late.

> Source: common knowledge; the picking figures are course assumptions.`,"1znymfgw6yq":`> Lesson question: **the own van costs only VND 8 thousand an order, carrier A charges 26 thousand. So buying another van pays?**

After this lesson, you can compute the break-even point between own transport and outsourcing, describe a TMS and draw a stepwise road map *(CLO1, CLO3, CLO5)*.

## 1. Fixed cost changes the answer

> [!EXAMPLE] Example 4: How many orders make a van break even?
> **Data:** the van costs a fixed VND 24 million a month plus VND 8 thousand per order. Carrier A charges VND 26 thousand per near order.
>
> **Sum:** 24,000 / (26 - 8) = 1,333.3, so at least 1,334 orders a month.
>
> **Now:** the van carries 1,800 orders: 24 + 14.4 = VND 38.4 million, or VND 21.3 thousand each. Carrier A would cost 1,800 × 26 = VND 46.8 million. The van saves VND 8.4 million a month.
>
> **A second van:** 2,300 near orders are still outsourced. In pure arithmetic that is enough, but only if they fit the hours and area one van can cover.
>
> **Conclusion:** comparing 8 with 26 is the wrong comparison. The right question is "can we keep above 1,334 orders every month, slow months included?"

## 2. What does a TMS do?

A **transport management system (TMS)** links orders to trips. Five main functions:

1. **Choose the carrier:** compare price and pass rate by route.
2. **Plan routes:** group orders and sequence stops.
3. **Track:** update status and warn customers of delays.
4. **Check freight bills:** compare the carrier's invoice with contract prices.
5. **Report:** cost and pass rate by carrier, route, week.

In a small project, function 4 often pays back first. If 2% of the two carriers' fees are wrong in their favor, on fees of VND 119.8 million a month about VND 2.4 million slips away unseen.

## 3. Five levels, one step at a time

| Level | What it looks like | Next step |
| :--- | :--- | :--- |
| 1 | Calls, chats, notebooks | Log every order in one table |
| 2 | Spreadsheets, one portal per carrier | One shared order code |
| 3 | Systems linked by API | Measure OTIF by carrier and route |
| 4 | Rules choose the carrier | Forecast demand |
| 5 | Forecasts and adjusts itself under supervision | Keep data clean |

Warm Kitchen is at level 2. A sensible plan is level 3 in six months: one order code, API links with carriers A and B, OTIF every week. Jumping to level 5 means running optimization on wrong data. Going green starts here too: to cut emissions you must first know the kilometers and the share of empty trips.

> [!TIP] Subscribe first, build later
> Use monthly software to learn what you need. After a year you will know enough to tell which part is worth building.

> [!WARNING] A common mistake
> Comparing variable cost only and forgetting driver leave, breakdowns and slow seasons.

> Source: common knowledge; simulated course data, the van's fixed cost is an assumption.`,t6ehm69h27:Qe,"3pq8tvlyhq":"Planning, carrying out and controlling flows of goods and information to customers",xduaey2kjo:Ye,yijdtwdjvi:Je,nsjz05xou2:Ze,o19j446sg4:$e,"1ijrkjs9kil":"A third party that performs a full logistics service","11uy0cj4sy3":"A coordinator of several 3PL firms and their information","1nqnw4fu0v0":"Transport management system",yx1vq5e5ll:en,"1l4k2mkil6u":"Own-van break-even","196na1iiypw":"Fixed cost / (outside fee - variable cost per order)","7rsrf1p01z":"True cost per order","1rbodmf8t2s":"Fee + failure rate × cost of a failed order","22407cgyl82":"Which activity belongs to internal logistics?",m0kqpbsie5:nn,"17g9aiu3x2t":"The carrier delivers to the customer","1pw7oen3txh":"The supplier ships to the warehouse","1ovayk7da4c":"Customs clearance","1jnsve7vclj":"Picking and packing take place behind the warehouse door, under the firm's own control.",ude2ygp7o2:tn,"1ghnnldfmbe":"Cost per order","7lbouwe1s2":"Trips per day",q5wertyjpl:on,"1lpv6q6ak70":"Both conditions must hold for the order to count.","1cnfksbl4q1":"A customer gets a dented item and the parties blame each other. Which data help most?","10i78ryrdbt":"Monthly revenue",eicxqa917m:sn,"13klp5nl15n":"Supplier list","1yqa4i4xxek":"Closing stock","1e6f4aux8an":"Whoever accepts without reporting damage is responsible from then on.","1gb41hvs7mt":"Warm Kitchen hires a firm to coordinate carriers A and B and the information system of the chain. Which model is it?","1aebn924o2t":"A party coordinating several providers and the information system is a 4PL.",tmcr32mc4a:an,"2fc87khsrz9":"Buy AI route optimization",ew1ywo7gob:rn,"262m8z6wsuc":"Replace every carrier","2fgj9dqyzb":"Log every order in one standard table","14633xdhbv9":"Every higher level first needs complete, consistent order data.","1uwrhjllgvk":"Own van: fixed VND 20 million a month, variable VND 10 thousand per order. Outsourcing: VND 30 thousand. What is the monthly break-even?",tg667j7q4q:hn,"1bnzpfpdt29":"667 orders",s5t4u3yjs3:cn,"1c7oq42h0d2":"500 orders","1m7yh72vws2":"20,000 / (30 - 10) = 1,000.",dm00jqym47:ln,hie7pa4e3k:dn,t6t584m95r:un,"1qz9om59536":"The two are equal",yj1r2pxmsp:mn,gtjgj1qn6y:pn,"1kl2f4fksgp":"500 orders: 40 late, 30 short, 10 both (counted in both). What is OTIF?",al8cyramd8:fn,"1hxgeevsjmv":`> **AI use level: AI-0 (no AI while presenting and answering questions).** While preparing, your group may use AI to check spelling and suggest a structure, but every number must be recomputed by you and every member must be able to explain it. The last slide states what AI helped with.

## Requirements

The same group, prepared from week 5, presented in week 6. The topic from the syllabus: **the role of information systems in modern logistics management**, presented as advice to Thao *(CLO1, CLO2, CLO3)*:

1. **The question:** how should Warm Kitchen deliver online orders over the next six months, and which system does it need to follow them?
2. **Evidence:** at least four figures from deliveries.csv, including OTIF by carrier **and** by zone. Check them against the known numbers.
3. **Two options** with true cost per order (Lesson 5.5) and the break-even point if a van is involved (Lesson 5.4).
4. **One diagram** of data moving between the web shop, WMS, TMS, carriers and accounting, with the scan at each handover marked.
5. **Present for 15 minutes, then 5 minutes of questions.** Open with the advice, close with what could change your mind. Every member speaks.

**What to submit:** at most 8 slides, a calculation file (spreadsheet or SQL) that others can rerun, and a task list. You may use a real logistics firm instead of Warm Kitchen if you have figures and clear sources. Length and page counts are suggestions of the open course; at the university follow your lecturer.

> [!TIP] The first slide is the answer
> Write your advice as one sentence with a number on slide one. The rest only proves it.

> [!WARNING] Telling the history of logistics
> Five slides of definitions do not help Thao decide. Keep concepts to one slide.`,"27bb9jh4rlq":"Slide design (CLO3)",w1r1gurdi2:yn,"2a9g8evsms":"Content (CLO2, CLO3)","10h2kea0i17":"Four correct figures, carriers compared on the same route, true cost per order, two options and concrete advice.","1w2uatxapbw":"Technical support (CLO1)","14b9gfhv71e":"A clear data flow drawing, a calculation file that can be rerun, a backup copy.","19yu3h1oeml":"Delivery and answers (CLO3)","2cah71i44a7":"Opens with the advice, clear voice, every member speaks and can explain the numbers.",rq09c0uvks:wn,"1p6vzqs8zz6":"15 minutes, within 1 minute either way.","1iy39hfex6i":`> Lesson question: **Thao says "build me returns software that is really fast". How fast is fast, and fast for whom?**

After this lesson, you can choose a survey method, write measurable requirements with acceptance criteria and rank them *(CLO2, CLO4)*.

## 1. The case of this chapter

Each month 240 online customers return goods to Warm Kitchen. They send a message, staff look up the order, ask the warehouse, ask accounting, type into two spreadsheets and only then refund. Customers wait 6 days on average. The next four lessons go full circle with this one case: ask, draw the process, draw the data, operate. You will repeat the steps with a real firm in your essay.

## 2. Four ways to survey

| Method | Tells you | Weak point |
| :--- | :--- | :--- |
| Interview | Reasons, exceptions, pains | People tell what should happen, not what does |
| Observation | Real work, real times | People act differently when watched |
| Documents and data | Volume, errors, seasons | Does not say why |
| Questionnaire | Views of many people | Bad questions, bad answers |

Use at least two methods and compare them. At Warm Kitchen staff say "each return takes 10 minutes"; Long timed 12 returns and found 25 minutes. Nobody lied: they forgot the second typing and the call to the warehouse.

## 3. From words to requirements

**Functional requirements** say what the system does. **Non-functional requirements** say how well: fast, safe, easy, works offline. Each requirement needs an **acceptance criterion**, a test on which two strangers would reach the same verdict.

| What was said | Requirement | Acceptance criterion |
| :--- | :--- | :--- |
| "Really fast" | The customer gets a decision within 1 working day | 95% of 40 test cases meet the limit |
| "No typing twice" | One entry seen by warehouse and accounting | Create 1 slip, both screens show it within 1 minute |
| "Safe" | Whoever creates a slip cannot approve its refund | Try with the same account: refused |

> [!EXAMPLE] Example 1: How much work is being lost?
> **Now:** 240 × 25 / 60 = 100 hours of work a month.
>
> **Without retyping and the call:** 14 minutes each, 240 × 14 / 60 = 56 hours.
>
> **Sum:** 44 hours saved at VND 52 thousand an hour is VND 2,288 thousand a month.
>
> **Conclusion:** the labor saving is small. The main reason for the project is the customer's 6-day wait, so requirement number one must be waiting time, not typing minutes.

Rank with **MoSCoW**: Must, Should, Could, Won't (this time). The last group matters most, because it stops the project from swelling. For Warm Kitchen: a shared return slip and no self-approval are musts; photos of damaged goods should be there; automatic messages could be; a chatbot will wait.

> [!TIP] The question that opens doors
> Do not ask "what software do you need?" Ask "the last time a customer returned something, what happened, step by step?"

> [!WARNING] A common mistake
> Writing a solution where a requirement belongs: "must have a green button with AI". A requirement is what must be achieved; a button is one of many ways.

> Source: common knowledge on systems analysis; the return figures are assumed.`,"2cj5p9rov3a":`> Lesson question: **each return takes only 25 minutes of work. So where do the 6 days go?**

After this lesson, you can draw the current and new process in BPMN, compute time efficiency and point out the bottleneck *(CLO2, CLO4)*.

## 1. Six symbols to start with

**BPMN** (Business Process Model and Notation) is an international standard for drawing processes. The full set has over a hundred symbols, but these six cover most office processes:

| Symbol | Shape | Meaning |
| :--- | :--- | :--- |
| Start and end events | Thin circle, thick circle | What starts it, what closes it |
| Task | Rounded rectangle | One job by one person or machine |
| Gateway | Diamond | Branch on a condition |
| Sequence flow | Solid arrow | Order inside one organization |
| Message flow | Dashed arrow | Exchange between two organizations |
| Pool and lane | Horizontal frame | An organization, and roles inside it |

Naming rules: a task starts with a **verb** ("Check order"), a gateway is a **question** ("Within 30 days?"), and each branch leaving a gateway must state its condition.

## 2. Warm Kitchen's new process

\`\`\`text
CUSTOMER    (o) Send photo and order code ........................ Get refund (O)
                     :                                                 ^
SERVICE        Create return slip -> <Within 30 days?> -no-> Explain -> (O)
                                          | yes
WAREHOUSE                          Receive and check goods -> <OK to accept?>
                                                                   | yes
ACCOUNTING                                              Approve refund -> Pay
\`\`\`

Reading it: circles are events, < > marks a gateway, dots are messages between customer and firm. One branch is left out: when the warehouse refuses, the case goes back to customer service to explain. Draw the full version in a free tool such as bpmn.io or draw.io.

## 3. Working time and waiting time

> [!EXAMPLE] Example 2: Time efficiency of the process
> **Now:** 6 working days × 8 hours × 60 = 2,880 minutes, of which 25 are real work: 25 / 2,880 = 0.9%.
>
> **Where the waits are:** 2 days for the warehouse to answer; 3 days for accounting, which approves in one batch on Fridays; 1 day for retyping (rounded).
>
> **New process:** 14 minutes of work within 1.5 days, or 720 minutes: 14 / 720 = 1.9%.
>
> **Conclusion:** approving daily instead of weekly cuts more than any software. And that change is free.

This is the biggest lesson of the chapter: **fix the process first, then computerize it**. Automating a bad process only makes it bad faster.

> [!TIP] Draw with the people who do it
> Put a large sheet on the wall, one sticky note per task, and let the people arrange them. An hour of this reveals exceptions your drawing never had.

> [!WARNING] A common mistake
> Drawing only the smooth path. Most of the effort lies in exceptions: a lost receipt, a missing part, an order two days past the limit.

> Source: common knowledge on process modeling; the figures are assumed.`,dettitwpyr:gn,lmuuqbnh7o:bn,"1lg08b9tq77":`> Lesson question: **with one sheet of paper to convince Thao to spend money, what would you write?**

After this lesson, you can complete a full system analysis and defend a proposal with cost, benefit and risk *(CLO1, CLO2, CLO3, CLO4, CLO5)*.

## 1. Seven stages in four weeks

| Stage | Week | What you must have | Lesson |
| :--- | :---: | :--- | :---: |
| 1. Choose a firm and one process | 7 | One question, written consent | 6.1 |
| 2. Survey | 7 | Two interviews, one observation | 6.1 |
| 3. Draw the present | 8 | Component map, BPMN, waiting times | 1.3, 6.2 |
| 4. Draw the data | 8 | DFD, ERD, rights table | 4.5, 6.3 |
| 5. Compare two options | 9 | Three-year cost, weighted scores | 3.4 |
| 6. Risks and road map | 9 | Backups, law, training, stop points | 6.4 |
| 7. Write and cross-check | 10 | Essay, checklist | 6.5 |

## 2. A one-page business case

> [!EXAMPLE] Example 5: Warm Kitchen's returns project
> **Cost:** VND 18 million once (setup, training) and VND 1.2 million a month.
>
> **Sure benefit:** labor saved, VND 2.3 million a month. Net VND 1.1 million, payback in 18 / 1.1 = 16.4 months.
>
> **Estimated benefit:** 10 more customers kept each month by fast refunds, VND 190 thousand of gross profit each, or VND 1.9 million. Net rises to VND 3 million, payback in 6 months.
>
> **Conclusion:** show both figures and say the second is an estimate. Propose two steps: first approve daily, which is free; measure for one month, then buy the software.

## 3. Ten-point checklist

1. The question names a decision maker and a date.
2. All five components appear: people, process, data, software, hardware and network.
3. The BPMN shows at least one exception.
4. Working and waiting times measured by the group.
5. No unresolved many-to-many relation in the ERD.
6. No single person closes a money process in the rights table.
7. Two options, one of them "change the process only".
8. Cost over three years with a bad case.
9. RPO, RTO and the 72-hour deadline when personal data are involved.
10. Names of people and customers in pictures are hidden.

**Cross-check:** swap papers with another group for 30 minutes each. The checkers redo one sum and walk one exception through the BPMN. Where they get lost, your reader will too.

## 4. Keep learning as technology changes

The software you learn today may have another name in three years; ways of asking, drawing and calculating will not. Each quarter do three things: read one sourced report on business systems, try one free tool for an hour, and write five lines on "what this could change where I work". Before trusting an AI advertisement, ask this course's three questions: where are the master data, who is responsible when it is wrong, and how many measured hours does it save.

> [!TIP] Choose a small firm nearby
> A repair shop or eatery you can visit three times beats a corporation you can only read about.

> [!WARNING] A common mistake
> Writing the proposal first and surveying to prove it. Let at least one finding change your mind, and tell that story in the paper.

> Source: drawn from earlier chapters; the project figures are assumed.

## Exercises and self-check

1. Rewrite "the screen must be easy to use" as a requirement with an acceptance criterion.
2. A process has 40 minutes of work and lasts 4 days of 8 hours. Compute time efficiency.
3. A shop has 30 transactions an hour and accepts retyping at most 60. What is the longest RPO?

> [!NOTE] Answers
> Question 1: for example "a new employee completes a return slip in 3 minutes without asking anyone", tested with 5 people. Question 2: 40 / 1,920 = 2.1%. Question 3: 60 / 30 = 2 hours.`,"2681xl44y9s":"Acceptance criterion","1cnylmdtjer":"A test on which two strangers reach the same verdict","1a9tzg7hcvv":"Non-functional requirement","1dy5qp9j8tj":"How well the system must work","2ciqg0meft8":"Must, Should, Could, Won't this time","1nf8lih0nge":"Gateway in BPMN","19k1tt0m0aq":"A diamond that branches on a condition","2atrq39dwsb":"Time efficiency","1koip8qebv9":"Working time / total elapsed time","1mvexo4qdj5":"Context diagram","24o3ycy5fk0":"The top-level DFD, with the whole system as one box","53cooivkg6":"The most data you accept losing, measured in time","1t1zh8d86i4":"The longest time allowed to be running again","1537zch2s7m":"The 3-2-1 rule","3yftrrhje2":"Three copies, two kinds of storage, one separated",xan0ekpl70:vn,"2bx1fx956ub":"A branch on a condition",pllhgir1zk:kn,"1tp26ayv6ww":"An organization","1cv6ld8q326":"The end point","7sln15ohcd":"A diamond is a gateway; a task is a rounded rectangle.",jq877pw9p7:An,"1g2u6tk6vpi":"Encrypt passwords","1kriy1uk6tf":"Add disk space","2253o0a3axb":"Sort alphabetically","25a5v5516gj":"Link a row to an existing row in another table",zopl7bw2jq:Tn,"28ufwoc5xm7":"Which requirement can be tested?","9x72owg9h7":"The software must be modern",qkppft7l3a:Nn,vfalkd69vm:Cn,hbhgqxrehv:Dn,"1adre5qzmq0":"Only a requirement with a number and a way to measure gives everyone the same verdict.","226jcobcmm1":"Students take many courses and each course has many students. What does a relational database need?",ndyyw6ryc4:xn,eau3cajdc6:Sn,asm9po904x:qn,"2be8rj80dph":"Make one table per course",ye25igpd8o:Wn,"788fr2rp32":"Which backup helps most when ransomware has spread across the company network?","1cahqgd9pga":"The copy on a constantly synced standby","5rdeiyagxu":"The copy in a shared folder","1upvwxp3tpx":"The copy on the same disk","8t3sdw5tih":"A separated copy that has been test-restored",j7su4aglnu:En,"146v2yyf1kk":"A process has 30 minutes of work and lasts 5 days of 8 hours. What is its time efficiency?",t4rl8whhh7:Pn,"1okecgpj74y":"12.5%","170mu4olyc2":"0.4%","1bmrkc9crwb":"5 × 8 × 60 = 2,400; 30 / 2,400 = 1.25%.","1mwpl14xo7":"A shop has 40 transactions an hour and backs up every 3 hours. In the worst case, how many must be retyped?","23bki4qpo6e":"A failure just before the next backup loses the full 3 hours: 40 × 3 = 120.",wf19pladn:In,"5sf66m84oe":"6 months",o4vjojsv5y:Ln,"1i7dp7bo6cj":"Net benefit 4 - 1 = VND 3 million a month; 24 / 3 = 8.",mzekexbns3:On,"1d1luhtaihj":"Structure (CLO1)",t56rkxuq83:Vn,"1b1ksi9bh8b":"Content of the parts (CLO1, CLO2, CLO3)",i4mncafujm:Rn,nzrek3bqcz:Mn,"8twwref7if":"Two options compared by three-year cost with a bad case, measured figures kept apart from estimates.","1ssc3hwppn1":"Conclusion and road map (CLO4, CLO5)",wy880tzscl:jn,"1pnlhwuv48l":"Format and citation (CLO1)","129yikcwf1r":"Few errors, at least six sources in APA 7, AI help stated and contributions listed.","15kbcx0zum5":"Which parts make up an information system?",m1ti8i4984:zn,"1c8la3yxy9j":"Only data and reports","15lrspyvp25":"Only the IT department","270eoj6lzbt":"Without people or process, even good software gives no reliable information.",pi9omglb4j:Fn,h4mbxsa1je:Bn,"1rpufrr5lc0":"Which system manages locations, receiving, put-away and picking in a warehouse?",x8wb6ur309:Kn,"15lw3h4amu4":"What is the main feature of ERP?",r2g0d2bvw4:Hn,"2fkcesnsu8n":"It serves accounting only",lrhlt847d3:Gn,"28d1p0dxmtn":"It needs no shared process",cajpxark6u:_n,pu7h70d5r4:Un,fuy8ka79om:Xn,okg880oesb:Qn,"1vqjwppi6xr":"Weather log",qh4532lcyx:Yn,l2iwgflgak:Jn,"18uc7l6jqm6":"CRM and FRM","1vzag833fwu":"HRM and TMS",jgqano08ky:Zn,u6sojugb7t:$n,gcmf0btnfq:et,"1n4i95zur9j":"A supplier's invoice is higher than the purchase order. Which control stops overpayment?","144unsgyfd4":"3-2-1 backup",qhvh8ne2tr:nt,ab7txntur3:tt,"3dx0gtptxo":"Drop X at once","1kn37gmx9ag":"Average the two figures","10gpj8t3gdv":"Compare both on the same route","2egaupph44h":"Ignore it, differences are normal",sjzcqzed5:ot,"1yjoj3b9k1k":"A survey shows that 3 of the 6 days of refund waiting come from weekly approval. What should be done first?","1pw5c6vke3p":"Switch to daily approval","10g97ac9g4i":"Buy a stronger server","1mfvporrhni":"Build a chatbot","1caivmtzqzc":"Hire more typists",nvtwl59o1j:st,"27iwwfkym1w":"The vendor says support for your version ends in 14 months. What is the best response?",yn2tctsrz:at,"7sz25hqw7q":"Migrate this week without testing","2gmctwkx5wp":"Turn off all updates","1pu081p41ni":"Plan: inventory, compare options, test, move before the date","1zuz2hp0jc0":"There is time to do it in order; waiting until the end removes your choices.",w3jmxk8c4h:rt,shpf49twmc:it,"22v4dfa44u5":"The person who created that return slip","1uavjfe17kd":"An assigned person with no link to the slip","1lbbxk4fvdw":"The director","2eec7uiewcq":"Segregation of duties: a creator does not approve.",b3v4bxc8s6:ht,"18y3koxwlx9":"Can the interface color be changed?","1gb5r2ssbwo":"Have competitors bought it?","18rd14eavcp":"Are our data accurate enough, and how many measured hours does it save?","1oppacxe802":"Is there a year-end discount?","1wvumoaa016":"Wrong data make wrong AI; benefits must be measurable.",iabbn7hknu:ct,j2198xzc06:lt,"1h3g3br4uau":"A project costs VND 300 million once and VND 10 million a month and brings VND 35 million a month. What is the payback?","8548dlpt0k":"8.6 months",xubi4qvf93:dt,"8i1tzrz8l2":"Net benefit 35 - 10 = VND 25 million; 300 / 25 = 12.","1mfxewjpil3":"A process has 24 minutes of work within 2 days of 8 hours. What is its time efficiency?","1gtx1dd6h6q":"0.5%",kfyd7elaar:ut,"1c4blym1nf":"24 / (2 × 480) = 2.5%.",qmmek16ft2:mt,"1j4g2lzxr9":"Own van: fixed VND 18 million a month, variable VND 12 thousand per order. Outsourcing: VND 27 thousand per order. With 1,000 orders a month, which is better?","2ghjjg3uj2d":"Outsourcing, VND 3 million cheaper",mj4iushpa3:pt,nf7uwc2vtg:ft,s532g6dnff:yt,"1l0aydd9ffh":"Own van: 18 + 12 = VND 30 million; outsourcing: VND 27 million. Break-even is 1,200 orders.","298z1en1m6":"800 orders: 64 late, 40 short, 24 both (counted in both). What is OTIF?","18hcjyry05p":"Failed: 64 + 40 - 24 = 80 orders; 720 / 800 = 90%.",wfw66zfsk9:wt,"1c9xj68tadj":"About 7 hours","1g748xunsoe":"About 4 minutes","1gi67j76ghy":"One day","19j3lu50ltj":"About 43 minutes","2dpxn030ev5":"30 × 24 × 60 = 43,200 minutes; 0.1% is 43.2 minutes.",w063nn1jwc:gt,cgnbjvvl5:bt,"1gr4goenrto":"VND -20 million",ngkarmb8u:vt,g4efrsvod6:kt,"1znins2lcpl":"Welcome to Management Information Systems (075399)!","12dgsryjdi6":"The course has 6 chapters over 10 weeks, follows syllabus 075399 and turns the practice part into five lessons of its own. Read the study guide, open the data page, then go to Chapter 1 to meet Warm Kitchen. Every tool in the course has a free version. You can ask questions in the Q&A section of each lesson."};export{r as a3l2iy301,tt as ab7txntur3,fn as al8cyramd8,V as aox0po5124,Be as asg02v2tv5,qn as asm9po904x,ht as b3v4bxc8s6,oe as bo2n891iiq,he as c4ry3klts9,Xe as c97b2wny5p,_n as cajpxark6u,bt as cgnbjvvl5,_ as cicnnsy436,se as cy5p3tbkeu,be as de09a5urrg,At as default,gn as dettitwpyr,ln as dm00jqym47,D as e4zt8cgyp3,t as e8sy6mtxmo,Sn as eau3cajdc6,sn as eicxqa917m,Ae as ejskm2mgd2,ye as ekjqvgk9mc,a as enmtmma8vv,ze as eowmf6gppm,rn as ew1ywo7gob,E as fsuzn03srq,Xn as fuy8ka79om,Le as fvxqdipwf9,kt as g4efrsvod6,B as g5carpwd2a,et as gcmf0btnfq,b as gcne6xoa9c,g as gdxv3qiadq,Ie as gevxys0sz7,e as gg2wi4lft9,Q as gncsqxwyi,pn as gtjgj1qn6y,C as gut049s0oo,W as h1unc2mfts,ie as h1w0kud7i0,Bn as h4mbxsa1je,Dn as hbhgqxrehv,_e as hf0vq439cf,dn as hie7pa4e3k,J as i3qtg5i830,Rn as i4mncafujm,ct as iabbn7hknu,x as ic4o4pidh5,P as icjutk9xnm,ke as id7bvofgys,Ue as ii6037jnxg,Ce as ioi1micpx3,T as ir6npm4yyy,lt as j2198xzc06,En as j7su4aglnu,ve as j8mr0b95ql,d as jcbl22vaso,Zn as jgqano08ky,me as jlk6rxrei,Y as jmfzatiqvr,ge as jppkgn4h6f,An as jq877pw9p7,Re as k9ktqoipec,ut as kfyd7elaar,Me as kjd9fx7v7v,Jn as l2iwgflgak,v as la1co3yjud,y as lbncbs3hk3,ue as ldg9gxiu9o,bn as lmuuqbnh7o,Gn as lrhlt847d3,s as luzn1x6cfj,He as lzmpd7p6o5,nn as m0kqpbsie5,zn as m1ti8i4984,p as m77spqx7ws,M as m9u1dpy46u,U as ma6xla5ubz,te as mhxscn6gs3,pt as mj4iushpa3,m as mju9znsr7x,S as mqa9b6jtly,de as mxqihwe1ep,On as mzekexbns3,ee as n0w9esfcgn,u as n7k5zoci3g,xn as ndyyw6ryc4,ft as nf7uwc2vtg,vt as ngkarmb8u,je as nqlqybgejk,Ze as nsjz05xou2,st as nvtwl59o1j,Mn as nzrek3bqcz,o as o02tb4yrg7,$e as o19j446sg4,Ln as o4vjojsv5y,Qn as okg880oesb,l as orqmbon3ou,Ne as p5pqxyiygd,O as pclm4lszl2,Fn as pi9omglb4j,kn as pllhgir1zk,Se as pqd6c2v9nx,G as prb8l6j06l,pe as pt907syio7,Un as pu7h70d5r4,on as q5wertyjpl,K as q8krbsiq6d,Yn as qh4532lcyx,nt as qhvh8ne2tr,Nn as qkppft7l3a,mt as qmmek16ft2,xe as qq9u5vg50g,z as qrvmfsak45,le as qsco6jqjvg,Hn as r2g0d2bvw4,Z as r5f348aj1t,R as r6r5spvyst,fe as r6zwe874y6,Ve as rbr5aioasf,L as rn25a4d6dj,wn as rq09c0uvks,j as s1386x40tz,yt as s532g6dnff,cn as s5t4u3yjs3,n as s9tn2qb6cv,I as sc0q17p04h,it as shpf49twmc,ot as sjzcqzed5,Pn as t4rl8whhh7,Vn as t56rkxuq83,Qe as t6ehm69h27,un as t6t584m95r,hn as tg667j7q4q,an as tmcr32mc4a,F as tz1cykwdzh,Oe as u51dt8ne78,$n as u6sojugb7t,tn as ude2ygp7o2,De as uoenuq4a21,Ke as v4jjprc6gz,ce as v60afa443,We as v7qlr8n7ma,ne as vds1bwb8ed,Cn as vfalkd69vm,f as viw1otnp2u,w as vvsusilb2j,k as vx4ujdfo3g,gt as w063nn1jwc,yn as w1r1gurdi2,rt as w3jmxk8c4h,re as w90wuia5mo,In as wf19pladn,wt as wfw66zfsk9,qe as wkx4xza7td,jn as wy880tzscl,Kn as x8wb6ur309,vn as xan0ekpl70,i as xbnk3vs8zq,Ye as xduaey2kjo,we as xi3i99wch0,Pe as xkadd2ya11,X as xr2c86jbsn,dt as xubi4qvf93,Ee as xudu4sg5ke,Ge as y22ao5c48g,Fe as y2fsqi1iig,Te as y7npqjtrme,q as yceb2znide,Wn as ye25igpd8o,h as yetu7z0zr0,Je as yijdtwdjvi,mn as yj1r2pxmsp,A as ylv6ip0yqc,at as yn2tctsrz,en as yx1vq5e5ll,H as yzzsv6sazr,N as z15jibrw3z,c as z1n1ty64j4,ae as zlfbwt1bdl,Tn as zopl7bw2jq,$ as zskrlup69c};
