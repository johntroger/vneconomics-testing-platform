const e=`**Little Lotus** is a fictional online skincare shop used throughout the course. All numbers were simulated by computer or assumed by our editors for practice and belong to no real business. The IP addresses in the files come from ranges reserved for documentation and point to nobody.

## 1. Two data files

| File | Rows | One row is | Used in lesson |
| :--- | ---: | :--- | :---: |
| [login_log.csv](https://staging-store.vneconomics.com/assets/secu01/login_log.csv) | 4,996 | One login attempt, 9 to 11/11/2026 | 8.2, 8.4 |
| [payments.csv](https://staging-store.vneconomics.com/assets/secu01/payments.csv) | 2,035 | One card payment in the same period | 7.2, 8.2, 8.4 |

Click a file name to download it, then open it in a spreadsheet. For SQL, install DuckDB (free) and try this in the folder with the files:

\`\`\`sql
SELECT three_ds, count(*) AS payments,
       sum((result = 'approved')::int) AS approved,
       sum(chargeback::int) AS chargebacks
FROM 'payments.csv' GROUP BY three_ds;
\`\`\`

## 2. Data dictionary

| Column | Meaning | Example |
| :--- | :--- | :--- |
| ts | Time | 2026-11-11 02:10:00 |
| ip | Network address of the request | 192.0.2.11 |
| account | Account code, not a real name | C1239 |
| result | Result: ok, fail; approved, declined | fail |
| client | Software that sent the request | python-requests |
| card_token | Card token | card_80743 |
| amount | Amount in VND | 420000 |
| three_ds | Passed 3-D Secure or not | yes, no |
| chargeback | Later charged back or not | yes, no |

## 3. The known numbers

Check all your work and every AI answer against these tables.

| Logins | Attempts | Failure rate |
| :--- | ---: | ---: |
| 9/11 | 1,032 | 11.1% |
| 10/11 | 1,062 | 10.6% |
| 11/11 | 2,902 | 68.2% |
| **Total** | **4,996** | **44.2%** |

| Payments | Approved | Chargebacks | Rate |
| :--- | ---: | ---: | ---: |
| With 3-D Secure | 1,003 | 1 | 0.10% |
| Without | 700 | 31 | 4.43% |
| **Total** | **1,703** | **32** | **1.88%** |

Chargeback value: VND 28,744,000 on card sales of VND 724,451,000. Password attack: 40 IP addresses, 1,900 tries, 24 successes. Card testing: 3 IP addresses, 260 cards.

**Little Lotus's business:** 600 orders a day, average value VND 420 thousand, gross margin 30%, 48,000 customer records, 18 staff. Main risks: account takeover VND 104 million a year, ransomware VND 90 million a year; budget VND 60 million.

## 4. Formula sheet

| Name | Formula | Lesson |
| :--- | :--- | :---: |
| Expected loss a year | Loss per event × events a year | 1.5 |
| Affine cipher | y = (a × x + b) mod 26 | 2.1 |
| RSA | c = m to the e mod n; m = c to the d mod n | 3.2 |
| RSA signature | S = h to the d mod n; check S to the e mod n = h | 5.1 |
| ElGamal signature | r = g to the k mod p; s = (h - x × r) / k mod (p - 1) | 5.2 |
| DSA and ECDSA | s = (h + x × r) / k mod q | 5.3, 5.4 |
| Trust in an alarm | True alarms / (true + false alarms) | 7.3 |
| Chargeback rate | Chargebacks / approved payments | 7.2 |
| Net benefit | Loss avoided - cost of the measure | 8.4 |

**Free tools:** OpenSSL (built into Linux, macOS and Git Bash on Windows), DuckDB, any spreadsheet, CyberChef in the browser. Enter only fake data in online tools.`,n=`> Lesson question: **a customer says "I never placed this order". What can the shop use as proof?**

After this lesson, you can name the property broken in an incident and choose a matching measure *(CLO1, CLO4)*.

## 1. The C, I, A triad

| Property | Question | A breach at Little Lotus | Measure |
| :--- | :--- | :--- | :--- |
| Confidentiality | Who may see it? | A former employee can still open the customer list | Access rights, encryption |
| Integrity | Was it changed secretly? | The bank account on an invoice was swapped | Hashes, digital signatures, logs |
| Availability | Is it there when needed? | The site is down on the night of a sale | Redundancy, backups, overload protection |

The three often pull in different directions. Five layers of passwords are very confidential, but orders wait. One shared account is always available, but nothing stays secret. The job of security is to choose a balance for each asset.

## 2. Two more that trade needs

- **Authenticity:** it is really that person, really that website. Customers need to know they are on the true Little Lotus site; Little Lotus needs to know that the person logging in owns the account.
- **Non-repudiation:** someone who agreed cannot say "it was not me". A password is weak evidence, because the shop could have written that log line itself. The digital signatures of Chapter 5 work, because only the signer holds the private key.

> [!EXAMPLE] Example 2: How much downtime does "99.9% available" allow?
> **Data:** a year has 365 × 24 = 8,760 hours.
>
> **Sum:** 99.9% allows 8.76 hours a year; 99% allows 87.6 hours, almost 4 days.
>
> **Conclusion:** ask a provider two things: which figure, and whether the downtime can fall on the night of a sale.

## 3. Practice naming incidents

> [!EXAMPLE] Example 3: Four events in one week
> **Monday:** a customer spreadsheet went to the wrong person. Confidentiality is lost.
>
> **Tuesday:** the price of a serum was changed from VND 390 thousand to 39 thousand. Integrity is lost.
>
> **Thursday:** a website that looks just like Little Lotus takes customers' money. Authenticity is lost.
>
> **Conclusion:** on Friday the site is down for two hours, a matter of availability. Four incidents need four different measures, and antivirus software solves none of them.

> [!TIP] Ask in order
> For each asset ask "what if it leaks, what if it is wrong, what if it is gone". Protect first the property whose answer worries you most.

> [!WARNING] A common mistake
> Believing that encryption covers everything. It keeps secrets, but by itself it does not tell you data was altered, and it cannot bring back deleted data.

> Source: common knowledge on information security.`,t=`> Lesson question: **do attackers usually break the lock, or are they usually invited in?**

After this lesson, you can classify an attack in two ways and name the most common ways in *(CLO1, CLO2)*.

## 1. Four kinds of interference

Picture information flowing from customer to shop. A criminal can step in four ways:

\`\`\`text
Normal        customer -----------------> shop
Interception  customer -------+---------> shop      (reads a copy)
                              +--> thief
Interruption  customer ------X            shop      (blocks)
Modification  customer ---> thief ------> shop      (changes)
Fabrication                 thief ------> shop      (invents)
\`\`\`

| Kind | Property broken | Example |
| :--- | :--- | :--- |
| Interception | Confidentiality | Reading traffic on coffee shop wifi |
| Interruption | Availability | Flooding the site with fake requests (DDoS) |
| Modification | Integrity | Changing the receiving account |
| Fabrication | Authenticity | Fake site, fake transfer receipt |

Interception is a **passive attack**: it leaves no trace and is hard to detect, so we prevent it with encryption. The other three are **active attacks**: hard to stop completely, so we must detect early and recover fast.

## 2. The real way in

The Verizon DBIR 2026 looked at more than 31,000 incidents, over 22,000 of them confirmed breaches, in 145 countries:

| Factor | Share of breaches | Meaning for a small shop |
| :--- | :--- | :--- |
| Human element involved | 62% | Training is cheaper than equipment |
| Ransomware present | 48% | A separated backup is a must |
| Third party involved | 48% | Ask about security before adding a plug-in |
| Entry through an unpatched flaw | 31% | Update in days, not months |
| Entry with stolen credentials | 13% | Turn on two-factor login |

The shares do not add up to 100%, because one breach can have several factors. So the answer is: many breaches start at an open door, opened by someone inside or left unpatched.

> [!EXAMPLE] Example 4: The chance that at least one person clicks
> **Data:** Little Lotus has 18 staff. Suppose each has a 5% chance of clicking on a clever phishing email.
>
> **Sum:** nobody clicks: 0.95 to the power 18 = 39.7%. So at least one person clicks: 60.3%.
>
> **Conclusion:** do not build on the hope that nobody errs. Make sure one wrong click is not enough for a disaster.

## 3. In Viet Nam

The Ministry of Public Security recorded about 4,200 online fraud cases in 2025. The press gives different totals for the loss: nearly VND 5,000 billion in Nhan Dan on 23/6/2026, about VND 8,000 billion in Nguoi Quan Sat on 17/10/2026. When two sources disagree like this, quote both with dates; do not pick the larger one for effect. The first half of 2026 saw 959 cases, down 56% on the year, with losses of about VND 1,500 billion.

> [!TIP] Classify with two questions
> "Did they only look, or did they touch?" and "which property was broken?" Two answers tell you whether to prevent, detect or recover.

> [!WARNING] A common mistake
> Thinking "our shop is too small to attack". Most attack tools scan the whole internet automatically and do not choose by size.

> Source: [Verizon, DBIR 2026](https://www.verizon.com/business/resources/executivebriefs/2026-dbir-executive-summary.pdf); [Nhan Dan, 23/6/2026, in Vietnamese](https://nhandan.vn/muc-tieu-khong-chi-la-tien-post970942.html); [Nguoi Quan Sat, 17/10/2026, in Vietnamese](https://nguoiquansat.vn/4-200-vu-lua-dao-truc-tuyen-8-000-ti-dong-boc-hoi-bo-cong-an-canh-bao-khan-322502.html); [Dai Doan Ket, 24/8/2026, in Vietnamese](https://daidoanket.vn/thach-thuc-trong-lua-dao-truc-tuyen.html).`,s="Only permitted people can see it",a="Data are not changed secretly",o="Kerckhoffs's principle",i="Only the key must be secret, the algorithm is public",r="What are the three basic properties of information security?",h="Fast, cheap, durable",c="People, processes, machines",l="The program's source code",d="A criminal changes the receiving account on an invoice sent to a customer. Which kind of interference is it?",u="Modification, breaking integrity",m="Interruption, breaking availability",p="Genuine content was altered on the way, so it is modification, an active attack.",y="Because it rarely happens",g="Because it leaves almost no trace",f="An eavesdropper only copies; the data still flow normally, so encryption is the best answer.",w="Quantum computers",b="Natural disasters",k="Broken AES",v="A service promises 99.5% availability over a year of 8,760 hours. How many hours may it be down?",A="A risk costs VND 50 million per event, 2 events a year. A measure at VND 35 million a year cuts it to 0.5 events. What is the net yearly benefit?",S="Encryption with an authentication tag that detects tampering",T="What characterizes secret-key cryptography?",x="The key is published",C="Which cipher keeps the letters and changes only their positions?",E="Transposition",L="Vigenere",q="Since letters are unchanged, the ciphertext has ordinary letter frequencies.",D="Why is substitution broken although it has 26! keys?",P="Because the language's letter frequencies survive in the ciphertext",I="Keep it, since AES is unbroken",M=`> Lesson question: **multiplying 13 by 23 takes three seconds. How long to find two numbers whose product is 299?**

After this lesson, you can make a small RSA key pair and encrypt and decrypt a number by hand or with a calculator *(CLO1)*.

## 1. The idea

Rivest, Shamir and Adleman published RSA in 1977. The operation that is hard to undo is **factoring a large number into primes**. Multiplying two 1,024-bit primes is instant; splitting their product is beyond any ordinary computer so far.

## 2. Five steps to a key pair

1. Choose two different primes p, q and keep them secret. For example p = 13, q = 23.
2. Compute n = p × q = 299. This number is public.
3. Compute phi(n) = (p - 1) × (q - 1) = 12 × 22 = 264. This one is secret.
4. Choose e with no factor in common with 264, for example e = 5. **The public key is (299; 5).**
5. Find d such that e × d leaves 1 mod 264: d = 53, because 5 × 53 = 265. **The private key is 53.** Destroy p, q and phi(n).

## 3. Encrypting and decrypting

The plaintext is a number M smaller than n. Encrypt: C = M to the power e mod n. Decrypt: M = C to the power d mod n.

> [!EXAMPLE] Example 2: Sending warehouse code 42 to Little Lotus
> **Step 1:** 42 × 42 = 1,764; 1,764 mod 299 = 269.
>
> **Step 2:** 269 × 269 = 72,361; 72,361 mod 299 = 3. This is 42 to the power 4.
>
> **Step 3:** 3 × 42 = 126. This is 42 to the power 5, so C = 126.
>
> **Decrypt:** 126 to the power 53 mod 299 = 42. The next lesson shows how to compute the power 53 without 52 multiplications.
>
> **Conclusion:** anyone can send 126, but only the holder of 53 reads 42.

The attacker knows 299 and 5. If they split 299 = 13 × 23, they get 264 and then 53 in seconds. So the security of RSA rests entirely on the size of n.

> [!TIP] A quick check in three lines
> In Python: pow(42, 5, 299) gives 126, pow(126, 53, 299) gives 42, pow(5, -1, 264) gives 53. Try it with your own p and q.

> [!WARNING] A common mistake
> Taking d as the inverse of e mod n. It must be mod phi(n). In this example, using 299 instead of 264 gives a number that decrypts nothing.

> Source: common knowledge on RSA; examples re-run in Python 3.13.`,W=`> Lesson question: **can you raise a number to the power 53 with only eight multiplications?**

After this lesson, you can explain the RSA decryption rule, compute powers by square and multiply and say why padding is needed *(CLO1, CLO4)*.

## 1. Checking the decryption rule

Euler's theorem says: if M shares no factor with n, then M to the power phi(n) leaves 1 mod n. We chose d so that e × d = 1 + k × phi(n) for some whole number k. Then:

\`\`\`text
C^d = (M^e)^d = M^(e*d) = M^(1 + k*phi)
    = M * (M^phi)^k
    = M * 1^k
    = M      (mod n)
\`\`\`

When M is divisible by p or q, Euler's theorem does not apply directly, but working mod p and mod q separately and combining still gives the right result. So the rule holds for **every** M from 0 to n - 1.

## 2. Square and multiply

A real key has a d of 2,048 bits; multiplying one at a time would outlast the universe. The trick is to write d in binary, square repeatedly and multiply only the powers you need.

> [!EXAMPLE] Example 3: Decrypting 126 with d = 53
> **Binary:** 53 = 32 + 16 + 4 + 1.
>
> **Repeated squares mod 299:** power 1: 126; power 2: 29; power 4: 243; power 8: 146; power 16: 87; power 32: 94.
>
> **Multiply the four needed:** 94 × 87 = 8,178, remainder 105; 105 × 243 = 25,515, remainder 100; 100 × 126 = 12,600, remainder 42.
>
> **Conclusion:** 5 squarings and 3 multiplications, 8 operations instead of 52. For a 2,048-bit d, about 3,000 operations are enough.

## 3. "Textbook" RSA is not secure

The bare formula has three holes:

- **Guessable:** the same M always gives the same C. If the content is only "YES" or "NO", the attacker encrypts both and compares.
- **Multiplicative:** the product of two ciphertexts is the ciphertext of the product. Lesson 5.1 uses exactly this to forge a signature.
- **Small e, small M:** if M to the power e stays below n, taking a root is enough.

**OAEP** padding mixes in random data before encryption. A real test: encrypting "YES" twice with the same 2,048-bit key gave two completely different 256-byte ciphertexts.

> [!TIP] Use a library, do not write your own
> Do RSA by hand to understand; use a library to do business. In the library look for OAEP for encryption and PSS for signatures.

> [!WARNING] A common mistake
> Letting the running time depend on the key. The simple square and multiply above takes longer on a 1 bit, and someone timing it can work out the key. Good libraries hide this.

> Source: common knowledge on RSA; the OAEP test used Python's cryptography library.`,N=`> Lesson question: **are there messages that stay exactly the same after encryption?**

After this lesson, you can count the fixed points of RSA, choose a key size and outline a move to post-quantum cryptography *(CLO1, CLO2)*.

## 1. Fixed points

A **fixed point** is a number M for which M to the power e mod n equals M itself: after encryption it is still the plaintext. The numbers 0, 1 and n - 1 always behave so. The count is:

\`\`\`text
count = (1 + gcd(e-1, p-1)) * (1 + gcd(e-1, q-1))
\`\`\`

> [!EXAMPLE] Example 4: Counting for the key (299; 5)
> **Sum:** the greatest common divisor of 4 and 12 is 4; of 4 and 22 it is 2. So there are (1 + 4) × (1 + 2) = 15 points.
>
> **Checked by computer:** 0, 1, 47, 70, 91, 92, 116, 138, 161, 183, 207, 208, 229, 252, 298.
>
> **Share:** 15 / 299 = 5%. With real 2,048-bit numbers the share is so tiny that you never meet one by chance.
>
> **Conclusion:** fixed points are a curiosity of small numbers. Random padding removes what worry is left.

## 2. Choosing a key size

| Key | Status in 2026 | Strength close to |
| :--- | :--- | :--- |
| RSA 829 bit | Factored in 2020 | Do not use |
| RSA 1,024 bit | Dropped from standards long ago | 80 bit |
| RSA 2,048 bit | Today's minimum | 112 bit |
| RSA 3,072 bit or P-256 | Good for new systems | 128 bit |

Most real attacks on RSA do not factor anything. Criminals steal the key file, exploit a poor random generator that gives two sites the same prime, or abuse the software's error messages.

## 3. Quantum computers and the year 2035

Shor's algorithm (1994) on a large enough quantum computer would factor numbers and solve discrete logarithms quickly, breaking RSA, Diffie–Hellman and elliptic curves. No such machine exists yet, but the risk of "**store now, decrypt later**" is real: data recorded today may be read in the future.

On 27/10/2026 NIST published the final IR 8547: RSA, ECDSA, EdDSA and Diffie–Hellman are deprecated after 2030 and disallowed after 2035 in systems that follow NIST standards. The replacement for key exchange is ML-KEM. In early 12/2026 NIST also signaled that the timetable may move faster. AES with 256 bits and SHA-2 are not on the list to be replaced.

Little Lotus has only two jobs this year: list where RSA or ECDSA is in use, and ask its suppliers of payment, certificates and servers for their migration plans. Being able to change algorithms without rewriting the system is called **crypto-agility**.

> [!TIP] Work out how long a secret must last
> Ask "for how many more years will this data be sensitive?" A card number, a few years; a health record, a lifetime. The longer it lives, the earlier you must migrate.

> [!WARNING] A common mistake
> Concluding that "quantum computers break all encryption". They break today's public-key systems; for AES and hash functions, long enough keys and outputs suffice.

> Source: [PostQuantum on the final NIST IR 8547](https://postquantum.com/security-pqc/nist-ir-8547-final/); [Encryption Consulting](https://www.encryptionconsulting.com/nist-ir-8547-final-pqc-transition/); the rest is common knowledge.`,O=`> Lesson question: **if decryption gives four answers, how do you know which is right?**

After this lesson, you can make keys, encrypt and decrypt with Rabin on small numbers and compare it with RSA on speed and security *(CLO1)*.

## 1. Making keys and encrypting

Michael Rabin (1979) fixed the exponent at 2. The private key is two primes p, q, both leaving 3 when divided by 4, which keeps decryption simple. The public key is just n = p × q. Encrypt: C = M × M mod n. A single squaring, faster than any version of RSA.

## 2. Decryption: finding square roots

Each number has two roots mod p and two mod q, which combine into **four** answers mod n.

> [!EXAMPLE] Example 5: Rabin with p = 11, q = 19
> **Public key:** n = 11 × 19 = 209.
>
> **Encrypt M = 50:** 50 × 50 = 2,500; 2,500 mod 209 = 201.
>
> **Root mod 11:** 201 mod 11 = 3; take 3 to the power (11 + 1) / 4 = 3 to the power 3 = 27, remainder 5. Two roots: 5 and 6.
>
> **Root mod 19:** 201 mod 19 = 11; take 11 to the power 5, remainder 7. Two roots: 7 and 12.
>
> **Combine:** four numbers below 209 satisfy both: 50, 83, 126, 159. The plaintext is 50.
>
> **Conclusion:** the four numbers alone do not tell which is right. The plaintext itself must carry a mark.

## 3. Picking the right answer

The usual way is to **add redundancy**: repeat the last few bits of the message before encrypting. After decryption, only the answer with a correct repeat is accepted. For example, require the last 3 bits of the binary message to repeat the 3 bits before them. A wrong answer passes by chance with probability 1/8; with 64 repeated bits this is practically 0.

## 4. Assessing it

| Criterion | Rabin | RSA |
| :--- | :--- | :--- |
| Encryption speed | 1 squaring | 17 operations with e = 65,537 |
| Decryption | Like RSA, plus choosing 1 of 4 | A single answer |
| Proof of security | Breaking it equals factoring n | No such proof is known |
| Textbook version against chosen ciphertexts | Reveals the private key | Reveals some messages |
| Real use | Rare | Very common |

The fourth row is worth remembering: anyone allowed to submit any ciphertext and get back a root can factor n. A system with a beautiful proof still fails when used wrongly.

> [!TIP] Check small cases by brute force
> One line of Python shows the four roots: list every r below 209 whose square leaves 201 mod 209. Compare it with your hand calculation.

> [!WARNING] A common mistake
> Choosing p or q that leaves 1 when divided by 4, such as 13. Then (p + 1) / 4 is not a whole number and the quick method fails.

> Source: common knowledge on the Rabin system; examples re-run in Python 3.13.

## Exercises and self-check

1. Make an RSA key with p = 7, q = 17, e = 5: find n, phi(n) and d.
2. Encrypt M = 10 with the public key from question 1.
3. Diffie–Hellman with p = 23, g = 5, a = 4, b = 3. Find the two numbers sent and the shared secret.

> [!NOTE] Answers
> Question 1: n = 119, phi(n) = 96, d = 77 because 5 × 77 = 385 = 4 × 96 + 1. Question 2: 10 to the power 5 = 100,000, which leaves 40 mod 119. Question 3: they send 4 and 10, and the shared secret is 18.`,R="Square and multiply",j="Public keys pass an AES key, AES encrypts the data",z="Rabin system",V="Encrypt C = M × M mod n; decryption gives four answers",H="The NIST post-quantum key exchange standard",G="Mai's public key",B="Only Mai's private key opens it, and only Mai holds it.",F="Factoring a large number into primes",X="Sorting a long list",K="Finding the shortest path",Y="Because RSA is many times slower than AES",U="What problem does OAEP padding solve?",Q="There is no certificate",_="The same message always gives the same ciphertext",$="They had broken every website by 2026",J="A group of 40 people uses a separate secret key for each pair. How many keys are needed?",Z="1,560",ee=`> **AI use level: AI-1 (AI-assisted).** Your group may use AI to go over concepts, find directions for research and check spelling. The timeline, risk table and judgments must be your own, from sources you have read. At the end state: which tools you used, for what, and what you checked and changed.

## Requirements

Groups of 4 to 5, starting in week 1, discussed in class in week 3. From the syllabus: **analyze one real attack** on a retailer, e-wallet, exchange or delivery firm that has been reported by the press or by the firm itself *(CLO1, CLO2, CLO3)*:

1. **Timeline.** From the first sign to recovery, with a source for each point. Where the sources are silent, write "unknown".
2. **Path of attack.** How the criminals got in, using the attack types of Lesson 1.3. Separate what is confirmed from what is guessed.
3. **Goals affected:** confidentiality, integrity or availability, one sentence of evidence each (Lesson 1.2).
4. **A risk table for Little Lotus.** If the same happened to Little Lotus, about how much would it lose? Use the figures of Lessons 1.1 and 1.5 and state your assumptions.
5. **A 20-minute class discussion:** 8 minutes to present, 12 to answer. The listening group must suggest a measure cheaper than the presenters' own.

**What to submit:** a file of 4 to 6 pages with the timeline, a drawing of the attack path, the risk table, three measures, a task list, the questions received with your answers, and at least three sources. Page counts are suggestions of the open course; at the university follow your lecturer.

> [!TIP] Start with the official statement
> Read the firm's own statement first, then the press, and online commentary last. Each step further holds more guessing.

> [!WARNING] Repeating the attack
> This is analysis on paper. Do not scan, guess passwords or access anyone's system, and do not download leaked data to look at.`,ne="Quality of ideas (CLO1, CLO2)",te="Data of any length to a short fixed string, not reversible",se="Collision resistance",ae="Two parallel lines, right halves swapped, a hash twice the block length",oe="Salt",ie="A random string for each password",re="Which is true of SHA-256?",he="The output is always 256 bits",ce="A hash has no key and always gives the same result for the same input.",le="A MAC cannot detect changes",de="What problem of single-length MDCs with DES did MDC-2 mainly fix?",ue="What is the best way to store customer passwords?",me="SHA-256 without salt",pe="Argon2id with a separate salt per person",ye="Anyone can call the address; only a correct tag shows it came from the gateway.",ge="About how many tries does a 100-bit hash stand before a collision?",fe="About 17 hours",we="About 6 seconds",be="ElGamal signature",ke="Identity-based signature",ve="Signature with compression",Ae="Which signature scheme was broken and is no longer used?",Se="To stop multiplying signatures and to sign fast",Te="To avoid needing a private key",xe="The hash breaks the multiplicative relation, and one signature covers a file of any length.",Ce="New signatures use RSA, ECDSA or EdDSA.",Ee="Two ECDSA signatures from one server have the same r. What comes first?",Le="Treat the private key as exposed, replace it and revoke the certificate",qe="2 to the power 7 = 128; 128 - 3 × 33 = 29.",De="On the curve with a loop of 19 points, what is 12G + 10G?",Pe="12 + 10 = 22 and 22 - 19 = 3.",Ie="2,000 / 50,000 = 4%.",Me=`> Lesson question: **is a finger drawing on a courier's tablet equal to a handwritten signature?**

After this lesson, you can classify electronic signatures under Vietnamese law, state when one equals a handwritten signature and write a signing procedure for a shop *(CLO1, CLO2, CLO5)*.

## 1. The legal framework today

| Document | Content | In force |
| :--- | :--- | :--- |
| Law on Electronic Transactions 20/2023/QH15 | The value of data messages, signatures and e-contracts | 1/7/2024 |
| Decree 23/2025/ND-CP | Electronic signatures and trust services; replaces Decree 130/2018 | 10/4/2025 |
| Decree 15/2026 | Amends Decree 23/2025 | 14/1/2026 |

The syllabus was written in 2022, when the 2005 Law and Decree 130/2018 still applied. Older materials citing them are now only of historical interest.

## 2. Three kinds by scope of use (Article 22)

1. **Specialized electronic signature:** created by an organization for its own activities only.
2. **Public digital signature:** used in public activity and backed by a public digital signature certificate. This is what individuals and firms buy or register.
3. **Official-duty digital signature:** used by state agencies in their official work.

**When does it equal a handwritten signature?** Under Article 23 a digital signature, and a specialized electronic signature that is certified as secure, has the same legal value as a person's signature on paper. Other kinds are not denied effect just for being electronic, but whoever relies on them must prove them. So the drawing on a courier's tablet is **not** automatically equal to handwriting; it is evidence, as strong as the data with it, such as location, time and photos.

**Conditions for a digital signature (Article 22, clause 3)**, in short: it confirms the signer and their approval; the signing data attach only to the approved content; only the signer controls them at the time; any later change can be detected; there is a valid certificate; the signing tool does not expose the key. You can see the mathematics of Chapters 4 and 5 behind each line.

## 3. Numbers and services

Maximum certificate life under Decree 23/2025: national root 25 years; public digital signature service 10 years; time stamp service 5 years; **subscriber certificate 3 years**. When a key seems compromised, the provider must report within 24 hours.

Individuals can now register a remote digital signature inside the VNeID app with several providers; the lesson video shows the steps. According to an article on Bao Moi in 9/2026, the country had over 33.6 million certificates.

> [!EXAMPLE] Example 4: A certificate that expires mid-contract
> **Case:** Mai signed a 5-year warehouse lease on 1/3/2026. Mai's certificate was issued on 1/6/2024 for 3 years, to 1/6/2027.
>
> **Analysis:** the signing date falls within the validity period, so the signature is valid. The lease runs to 2031 although the certificate expires earlier.
>
> **Conclusion:** the **date of signing** must be provable. Without a time stamp, in 2030 the other side could claim it was signed after the certificate expired.

## 4. Benefits, risks and a procedure for the shop

| Benefit | Risk | Mitigation |
| :--- | :--- | :--- |
| Remote, fast, cheap | Tricked into confirming on the phone | Read the document name before confirming |
| Every change is detected | The wrong version is signed | Check the version number |
| Non-repudiation | Someone else holds the token | One certificate each, with written delegation |
| Compact archive | The platform shuts down | Download originals with signatures and keep them |

If you suspect a key has leaked: ask the provider to suspend the certificate **at once**, list everything signed since the suspicion began, tell your partners, and only then look for the cause. The order is worth taping beside the computer.

> [!TIP] Check that a law is in force
> Before citing a decree, search its number on the Government portal and read the status line. Rules on digital signatures changed a great deal in 2025 and 2026.

> [!WARNING] A common mistake
> Calling everything a "digital signature". A pasted signature image, an OTP or an "Agree" button may be an electronic signature or another form of approval, with very different weight as proof.

> Source: [Law on Electronic Transactions, consolidated](https://datafiles.chinhphu.vn/cpp/files/vbpq/2026/3/36-vbhn-vpqh.pdf); [the Government on Decree 23/2025](https://xaydungchinhsach.chinhphu.vn/nghi-dinh-so-23-2025-nd-cp-quy-dinh-ve-chu-ky-dien-tu-va-dich-vu-tin-cay-119250225073330307.htm); [FastCA](https://fastca.vn/nd-23-2025-nd-cp-ve-chu-ky-dien-tu-va-dich-vu-tin-cay); [VBPO, 11/2026](https://vbpo.com.vn/chu-ky-so-la-gi/); [Bao Moi, 9/2026](https://baomoi.com/chu-ky-so-vuot-33-6-trieu-chung-thu-dich-vu-tin-cay-chuyen-sang-do-giao-dich-c56138929.epi), all in Vietnamese. This lesson is for study, not legal advice.

## Exercises and self-check

1. The browser says the certificate "is only valid for shop-khac.example" when you open Little Lotus. What could it be, and what do you do?
2. A firm signs 25 contracts a month: paper VND 90 thousand each, electronic VND 15 thousand plus a fee of VND 600 thousand a month. How much is saved?
3. A receiver draws a signature on a tablet. Name three data items to store with it to strengthen the proof.

> [!NOTE] Answers
> Question 1: a misconfigured server, a mistyped address or someone in the middle; enter nothing, check the domain and tell the shop through another channel. Question 2: 2,250 - 975 = VND 1,275 thousand a month. Question 3: for example server time, location, a photo of the parcel, the hash of the receipt.`,We="Proves when a document existed",Ne="A digital signature has the value of a handwritten one on paper",Oe="Subscriber certificate life",Re="At most 3 years under Decree 23/2025",je="This public key belongs to the named owner",ze="The password is strong",Ve="Under Viet Nam's Law on Electronic Transactions, what is a digital signature worth?",He="Worthless without a red stamp",Ge="To shorten the signature",Be="To do without a certificate",Fe="You suspect the company's signing key has leaked. What comes first?",Xe="Delete all old contracts",Ke="There are 8 domains and certificates last at most 47 days. About how many renewals a year?",Ye="About 8",Ue="About 376",Qe="365 / 47 = 7.8; 7.8 × 8 = 62.",_e="A certificate was issued on 10/5/2025 for the longest period under Decree 23/2025. Which document was signed within its validity?",$e="A subscriber certificate lasts at most 3 years: from 10/5/2025 to 10/5/2028.",Je=`> **AI use level: AI-0 (no AI while presenting and answering questions).** While preparing, your group may use AI to check spelling and suggest a structure, but every number and legal article must be looked up again by you. The last slide states what AI helped with.

## Requirements

The same group, prepared from week 5, presented in week 6. The topic from the syllabus: **benefits and risks of digital signatures in e-commerce**, presented as advice to Mai *(CLO1, CLO2, CLO3, CLO5)*:

1. **The question:** should Little Lotus move all contracts with suppliers and content creators to digital signing?
2. **Technical demo:** sign and verify a file with OpenSSL and show the altered copy being caught (Lesson 8.1 has all the commands). Keep screenshots as a backup.
3. **Legal basis:** put Articles 22 and 23 of the Law on Electronic Transactions in your own words, and give one case where a signature is **not** automatically equal to handwriting.
4. **Table of benefits and risks:** at least three benefits with numbers and three risks with mitigation; compare the three ways to hold a key in Lesson 6.2.
5. **Present for 15 minutes, then 5 minutes of questions.** Open with the advice, close with what could change your mind. Every member speaks.

**What to submit:** at most 10 slides, demo files with the document, signature and public key (no private key), a task list and the sources. Length and page counts are suggestions of the open course; at the university follow your lecturer.

> [!TIP] Let the class verify
> Hand out two nearly identical files and the public key, and let the class find the altered one. Those two minutes convince more than ten slides of definitions.

> [!WARNING] Confusing a digital signature with a picture
> If your slide shows handwriting to illustrate a digital signature, you are wrong from the start. Show the bytes and the verification result.`,Ze="Technical support (CLO4)",en="Opens with the advice, clear voice, every member speaks and can explain the work.",nn="Timing (CLO3)",tn=`> Lesson question: **is a burglar alarm that rings 200 times a day better than one that rings twice?**

After this lesson, you can tell firewalls, WAF, IDS, IPS and VPN apart, write simple firewall rules and compute how far an alarm can be trusted *(CLO1, CLO4)*.

## 1. Who guards which gate?

| Tool | Looks at | Does what | Building example |
| :--- | :--- | :--- | :--- |
| Firewall | Address, port, connection state | Allow or block | A guard checking passes |
| WAF | The content of web requests | Block requests that look like attacks | A baggage scanner |
| IDS | Traffic or machine logs | Only raises an alarm | A camera with a bell |
| IPS | As IDS | Raises an alarm and blocks | A door that locks on alarm |
| VPN | The path between two networks | An encrypted tunnel | A covered private walkway |

Firewall rules are read from the top and stop at the first match. The golden rule: the last line always **blocks everything**.

\`\`\`text
#  from           to            port   action
1  anywhere       web server    443    allow
2  office VPN     web server    22     allow
3  web server     database      5432   allow
4  anywhere       anywhere      any    DENY + log
\`\`\`

Read it so: customers reach only the website; Khoi manages the server only from the VPN; the database talks only to the web server. Move line 4 to the top and the shop stops; forget line 4 and the database is open to the Internet.

## 2. IPSec and VPN

TLS protects one application; **IPSec** protects **every packet** between two machines or networks. It has three parts: **IKE** agrees on keys (Diffie–Hellman and certificates), **ESP** encrypts and authenticates packets, **AH** only authenticates without hiding the content and is now rare. It has two modes: **transport** (wraps only the payload, between two machines) and **tunnel** (wraps the whole old packet in a new one, between two offices). WireGuard is a newer choice with few options, so there is less to misconfigure.

A common weakness of VPNs: anyone inside the tunnel is trusted too much. **Zero trust** thinking checks the person, the device and the permission at **each application**, even when the person sits in the office.

## 3. False alarms: the base rate problem

> [!EXAMPLE] Example 3: Is a 99% accurate IDS trustworthy?
> **Data:** 100,000 requests a day, 50 of them attacks. The IDS catches 99% of attacks and wrongly flags 1% of normal requests.
>
> **Sum:** true alarms 50 × 0.99 = 49.5; false alarms 99,950 × 0.01 = 999.5. In total 1,049 alarms a day.
>
> **Conclusion:** 49.5 / 1,049 = 4.7%: only 1 alarm in 21 is real. The person on duty will learn to switch the bell off. Cutting false alarms from 1% to 0.1% lifts the true share to 33%.

> [!TIP] Start with five alarms
> A small shop needs only five good alarms: a jump in failed logins, a new administrator account, an export of the customer list, a change to the payment page, an unusual outbound transfer from the server.

> [!WARNING] A common mistake
> Opening an admin port (22, 3389) or a database port to the Internet "just for the afternoon". Automatic scanners often find it within hours.

> Source: common knowledge on network security; IDS figures are assumed.`,sn=`> Lesson question: **a "wholesale customer" sends a .zip file with the list of goods wanted. What should Yen do?**

After this lesson, you can recognize signs of phishing and malware, place a flaw in its OWASP group and name the defense *(CLO2, CLO4)*.

## 1. People are easier to trick than codes are to break

Verizon's DBIR 2026, based on over 22,000 breaches in 145 countries, reports that 62% involved a human element, 48% ransomware and 48% a third party. The most common way in is now a software flaw (31%), then phishing (16%) and stolen credentials (13%).

Four scenarios aimed at sellers in Viet Nam:

1. **Fake wholesale buyer** sends a "product list" file with malware that seizes a browser already logged in to the admin page.
2. **Fake marketplace** says your store will be closed, with a login link.
3. **Fake courier** asks for a fee or for an app from outside the official store.
4. **Fake director** messages the accountant to transfer money at once, maybe with an AI-made voice.

The common signs: **urgency, fear or a bargain**, plus something to do right now. The rule for the whole company: stop, and confirm through **another channel** you already know.

> [!EXAMPLE] Example 5: Is a phishing drill worth it?
> **Data:** Little Lotus sends a test email to 18 staff. September: 6 clicked, 2 reported. December, after three short sessions: 2 clicked, 11 reported.
>
> **Sum:** the click rate fell from 33% to 11%; the report rate rose from 11% to 61%.
>
> **Conclusion:** clicks never reach 0%. The better measure is the **report rate**, because one early report can save the company. Do not punish those who clicked, or next time they will hide it.

## 2. Malware

| Type | What it does | Main defense |
| :--- | :--- | :--- |
| Ransomware | Encrypts data, threatens to publish it, demands money | Offline backups, restore tests, patches |
| Infostealer | Takes passwords and sessions from the browser | No unknown software, passkeys, log out |
| Banking trojan | Reads SMS, controls the phone | Install only from official stores |
| Botnet | Uses your machine to attack others | Change default passwords on cameras and routers |

In DBIR 2026, 69% of ransomware victims **did not pay**. Paying does not guarantee the data and it funds the next attack. What decides the outcome is a backup whose **restore has been tested**.

## 3. The OWASP Top 10 for 2025

| Code | Name | Example in a shop |
| :--- | :--- | :--- |
| A01 | Broken Access Control | Changing the order number in the address shows someone else's order |
| A02 | Security Misconfiguration | A backup folder left public |
| A03 | Software Supply Chain Failures | A WordPress plugin update carrying malware |
| A04 | Cryptographic Failures | Passwords stored with MD5 |
| A05 | Injection | Typing commands in the search box |
| A06 | Insecure Design | A voucher usable without limit |
| A07 | Authentication Failures | No limit on failed logins |
| A08 | Software or Data Integrity Failures | Trusting a price sent by the browser |
| A09 | Security Logging and Alerting Failures | A night of password guessing that nobody notices |
| A10 | Mishandling of Exceptional Conditions | The order is approved when the gateway fails |

**Fixing injection with one question mark.** Two ways to write the same order lookup, tested on sample data:

\`\`\`text
input typed in the box:   x' OR '1'='1

BAD   sql = "... WHERE phone = '" + input + "'"
      -> returns ALL 3 orders

GOOD  sql = "... WHERE phone = ?"   with (input)
      -> returns nothing: the input is only data
\`\`\`

In the bad version, what the customer types becomes **part of the command**. In the good one, a parameter is only ever data. Likewise, when showing customer reviews, special characters must be converted so that code appears as text and does not run (against XSS). Try these only on your own system; testing someone else's site without permission is against the law.

> [!TIP] Patch first what is being exploited
> DBIR 2026 puts the median time to fix critical flaws at 43 days. A WordPress shop should turn on automatic security updates and delete plugins it no longer uses.

> [!WARNING] A common mistake
> Validating only in the browser. Users can send requests straight to the server; every important check of price, rights and quantity must be repeated there.

> Source: [Verizon, DBIR 2026 executive summary](https://www.verizon.com/business/resources/executivebriefs/2026-dbir-executive-summary.pdf); [OWASP Top 10:2025](https://owasp.org/Top10/2025/0x00_2025-Introduction/); drill figures are assumed.

## Exercises and self-check

1. An IDS sees 20,000 requests a day, 10 of them attacks; it catches 90% and wrongly flags 0.5%. What share of alarms is real?
2. Place in an OWASP group: a customer changes the address from don=1001 to don=1002 and sees another person's order. Give the fix.
3. Choose authentication for three groups at Little Lotus: administrators, warehouse staff, customers. Explain briefly.

> [!NOTE] Answers
> Question 1: 9 true alarms, 19,990 × 0.005 = 99.95 false; true share 9 / 108.95 = 8.3%. Question 2: A01, broken access control; the server must check on every request that the order belongs to the logged-in user. Question 3: administrators must use a security key or passkey; warehouse staff use passkeys on warehouse devices with narrow rights; customers are invited to enable passkeys, with OTP as backup and an extra check for unusual logins.`,an="SET's dual signature",on="The issuing bank confirms the cardholder for risky payments",rn="Filters the content of web requests",hn="Input becomes a command; stopped with parameters",cn="Every version below TLS 1.2 has been retired because of weaknesses.",ln="A secret question",dn="Why was SET never widely used?",un="Because the dual signature was broken",mn="Because banks banned cards",pn="Because it had no encryption",yn="The server must take the price from its own database.",gn="Call back on the saved number and follow the two-person approval",fn="Transfer half first",wn="The voice may be made by AI; confirm through another channel known in advance.",bn="80 / (80 + 49,900 × 0.002) = 80 / 179.8 = 44.5%.",kn="An attack guesses a 6-digit OTP 3 times on each of 200,000 accounts. How many hits on average?",Lt="0.6",vn="0.003",An="With 3-D Secure: 2 chargebacks in 2,000 payments. Without: 9 in 1,500. How many times higher is the second rate?",Sn="4.5 times",Tn="9 times",xn="Mass trying of passwords leaked elsewhere, once per account",Cn="Containment",En="Discussing a scenario without touching real systems",Ln="Net benefit",qn="The computer has a virus",Dn="When it is only for learning",Pn="One IP trying many accounts with a high failure rate",In="Limit the length of user names",Mn="A server may have ransomware. Which containment step is right?",Wn="Delete the logs to clean up",Nn="Plug in the backup drive to copy data",On="Cut the network, keep it on and preserve the evidence",Rn="Say what happened, which data, what was done and what to do",jn="10%, normal",zn="90%, stolen cards are being tested",Vn="A personal data leak is discovered at 09:00 on 14/1. What is the final deadline to notify the authority?",Hn="09:00 on 17/1",Gn="72 hours is exactly 3 days.",Bn="A only",Fn="A and C",Xn=`> **AI use level: AI-1 (AI-assisted).** Your group may use AI to go over concepts, draft queries or formulas and check spelling. The diagrams, figures, arguments and wording must be your own. Never put a firm's real configuration or data into an AI tool. At the end state: which tools you used, for what, and what you checked and changed.

## Requirements

A final group paper written from week 7 to week 10. Write an essay of **3,000 to 4,000 words** *(CLO1, CLO2, CLO3, CLO4, CLO5)*. Choose **one** of three topics:

- **Topic 1:** A 90-day security plan for one specific online shop.
- **Topic 2:** Investigate the Little Lotus incident from the two log files, with alert rules and a response plan.
- **Topic 3:** Design a digital signing and key management procedure for a small firm that follows Vietnamese law and works with a foreign partner.

**Suggested structure:**

1. **Summary and introduction (10%):** three actions to approve, cost, benefit, who decides.
2. **Assets and risks (25%):** a data map, a risk table in money, assumptions stated.
3. **Technical measures (30%):** encryption, authentication, payment, logs; say which risk each one stops.
4. **People, law and response (20%):** training, rights, the 72-hour duty, the message to customers.
5. **Road map and conclusion (15%):** three 30-day phases, four measures, limits of the work, and 80 words from each member on one professional ethics commitment.

**Sources:** at least six in APA 7, including one textbook from the syllabus and two laws in force. The course's simulated data must be labeled as simulated.

**Individual contribution:** attach a table of who did which part and for how many hours, signed by all. The syllabus grades the group as one; the table helps the lecturer adjust when contributions differ widely.

> [!TIP] Tie each measure to a risk
> Draw two columns: risks on the left, measures on the right. Drop any measure with no risk to connect to.

> [!WARNING] A list of tools instead of a plan
> "Install a firewall, buy antivirus, use encryption" is not a plan. Without an owner, a date, a cost and a measure it does not pass.`,Kn="Structure (CLO3)",Yn="Five balanced parts with clear links.",Un="A clear data map, risks in money, technically correct measures tied to each risk, a response scenario.",Qn="Costs compared with benefits, alternatives considered, measured figures kept apart from assumptions.",_n="Format and citation (CLO5)",$n="Passwords, firewall, backup",Jn="Which algorithm is a widely used symmetric cipher today?",Zn="A VPN makes a tunnel, an HSM holds keys, a CA issues certificates.",et="Under the Personal Data Protection Law, how soon must a harmful violation be reported?",nt="Within 72 hours of discovery",tt="It sends advertising",st="It encrypts data and demands money",at="That is why an offline, tested backup is the most important shield.",ot="It is so fast that attackers can try millions of passwords a second",it="A slow salted function such as Argon2id or scrypt is needed.",rt="How does an HMAC differ from a digital signature?",ht="An HMAC cannot detect changes",ct="Going in by a known path avoids the fake site, and early reports help others.",lt="An order page shows other people's orders when the number in the address changes. What is the root fix?",dt="Hide the order number in small print",ut="Turn on HTTPS",mt="Whether the signature fits the key",pt="Whether the public key really belongs to that person",yt="Whether the hash ran",gt="Download nothing more, tell the company privately and let them fix it",ft="Ask for payment before reporting",wt="Downloading or publishing adds harm to the people in the data.",bt="To find someone to blame",kt="Because the software requires it",vt="3 × 7 + 5 = 26, which leaves 0 mod 26, the letter A.",At="VND 30 million",St="IP 1 only",Tt="IP 1 may be an office sharing a line; IP 3 is one person who forgot a password.",xt="1 hour left",Ct="Khoi's certificate expired on 30/6/2026. A contract signed on 12/6/2026 with a time stamp is disputed in 2028. Which statement is right?",Et="VNEconomics Editorial Board",qt={"2b33kfgjm22":`## 1. What will this course help you do?

After the course you can **see how cryptography protects an order, encrypt, sign and verify a file yourself, find traces of an attack in logs, and write a costed security plan for an online shop**. The mathematics needs only addition, multiplication and remainders; every example uses small numbers you can work by hand.

The course follows the syllabus **Safety and Security in E-Commerce (076774)** of the Digital Economics program, 3 credits, **150 hours**: 30 hours of theory, 30 of practice and 90 of self-study, spread here over 10 weeks. The syllabus asks for no earlier course. If e-commerce is new to you, look first at the E-commerce course (075450) on this platform.

**Books in the syllabus:**

- Nguyen Van Hung (ed.), Phan Quan Viet (2019), *E-commerce* (in Vietnamese), Finance Publishing House, Ha Noi (main textbook).
- NIST (2022), *Assessing security and privacy controls in information systems and organizations* (SP 800-53A).
- David Kim and Michael Solomon (2018), *Fundamentals of Information Systems Security*, Jones & Bartlett.
- William Randolph Simpson (2016), *Enterprise Level Security*, CRC Press.

The lessons, examples and questions here were **written by our editors** from public sources named in each lesson, and do not copy the books. Where they differ, follow your textbook and lecturer.

**Added to the syllabus:** its description mentions firewalls, IDS, IPSec, SSL and SET but no chapter teaches them, and the classical ciphers never reach modern ones. So the course adds AES, safe use of RSA, HMAC and password storage; **Chapter 7** on TLS, payment, networks, authentication and web attacks; and **Chapter 8** with four practice lessons. Three chapters with the same title "Hash functions and digital signatures" are renamed by content. Laws and figures were checked up to 27 December 2026 and keep changing, so look them up again before use.

## 2. How should you study each lesson?

1. **Answer the lesson question** in one minute, before you look at anything else.
2. **Watch the video** and note one new thing and one thing to check. The videos come from outside channels, some of them in English.
3. **Read the lesson and redo the sums** with a calculator or spreadsheet. Change one number and see whether the conclusion still stands.
4. **Use the flashcards** right after the lesson, then after one day and after four days.
5. **Take the quiz.** Below 70%, read the explanations and try again.

**10 weeks of 15 hours each:** Chapters 1 to 6 take one week each; Chapter 7 weeks 7 and 8; Chapter 8 weeks 9 and 10. The last four weeks are the 60 practice hours in the syllabus. Discussion in week 3, presentation in week 6, essay in week 10.

## 3. Assessment

| Component in the syllabus | Weight | On this platform |
| :--- | :---: | :--- |
| Group work | 30% | Assignment 1 |
| Group presentation | 20% | Assignment 2 |
| Final essay (group) | 50% | Assignment 3 |

Your total **on this platform** has three parts: assignments 60%, quizzes 20% and lesson completion 20%. If you take this course at the university, your lecturer decides the official grade. Under the syllabus, missing **more than 20%** of the classes bars you from the final assessment, and the pass mark is 4.0 out of 10. The open course certificate also needs at least 80% of the lessons and a score of 4.0.

## 4. Four rules for practice

- **Practice only on your own machine and data.** Scanning, guessing passwords or entering someone else's system without permission is against the law.
- **Never use real passwords** in exercises, and never send a private key to anyone, your lecturer included.
- **Small numbers to learn, standard libraries to use.** Every hand-worked example here can be broken in an instant.
- **Say what you do not know.** Mark what was checked and what is a guess.`,mtdnid2u25:e,"3h59jf5fmb":"The Government page [Decree 23/2025/ND-CP](https://xaydungchinhsach.chinhphu.vn/nghi-dinh-so-23-2025-nd-cp-quy-dinh-ve-chu-ky-dien-tu-va-dich-vu-tin-cay-119250225073330307.htm) presents the rules on electronic signatures and trust services, in Vietnamese. As you read, look for three things: the longest life of a subscriber certificate, the kinds of trust service, and which document the decree replaces. It was amended in early 2026, so check the current text before citing.","22tk0a46tg3":`> Lesson question: **if the shop lost every computer tomorrow morning, what could be bought again and what could not?**

After this lesson, you can tell information from information systems, then list and rank the information assets of an online shop *(CLO1)*.

## 1. Meet Little Lotus

**Little Lotus** is a fictional online skincare shop with 18 staff, about 600 orders a day and an average order of VND 420 thousand. Mai owns it, Khoi runs the technology and Yen looks after customers. It sells through its own website, an app and two marketplaces. Customers pay by card, wallet or bank transfer. The whole course follows these three people, from a password on a scrap of paper to an attack at 2 in the morning.

## 2. Information and information systems

**Information** is data that means something to somebody: "customer C0123 often buys serum and lives in district 7". An **information system** is people, processes, data, software, hardware and networks working together to collect, process, store and share it. **Information security** protects both from being read, changed, destroyed or interrupted, whether by criminals, by carelessness or by natural disaster.

A point often forgotten: people and processes are part of the system too. An employee who reads a verification code to a stranger on the phone has opened the door even when all the software works.

## 3. The asset register: job number one

Nobody can protect what they do not know they own. Khoi spent an afternoon on this table:

| Asset | Where | Owner | If lost or leaked | Level |
| :--- | :--- | :--- | :--- | :--- |
| 48,000 customer records | Website database | Khoi | Breach of personal data law, loss of trust | High |
| Payment gateway key | Configuration file on the server | Khoi | Criminals create fake refunds | High |
| Social media shop account | Phones of three employees | Yen | Lost channel, customers cheated | High |
| Product photos | Shared drive | Yen | Three days to shoot again | Low |

One column decides everything: the **owner**. An asset with no named owner is an asset nobody protects.

> [!EXAMPLE] Example 1: What is one hour of downtime worth?
> **Data:** 600 orders a day, VND 420 thousand each, gross margin 30%.
>
> **Sum:** daily revenue is 600 × 420 = VND 252,000 thousand. An average hour brings 252,000 / 24 = VND 10,500 thousand of revenue, or VND 3,150 thousand of gross profit.
>
> **Conclusion:** an hour at 21:00 costs many times more than one at 3:00, so use the peak hour when you plan for incidents.

> [!TIP] Start with money and customer data
> Follow one order from the click to the money, noting every place where information rests. You will have most of the register in an hour.

> [!WARNING] A common mistake
> Listing only equipment. A computer can be replaced in a day; a customer list, secret keys and trust cannot.

> Source: common knowledge on information security; Little Lotus and all its figures are fictional.`,rbbdpe502q:n,x7xarcfnew:t,"1vwc1q01jzj":`> Lesson question: **if everybody knows how the lock works, is the door still safe?**

After this lesson, you can use the vocabulary correctly, explain Kerckhoffs's principle and point out the three families in one checkout *(CLO1)*.

## 1. Eight words to remember

| Term | Meaning |
| :--- | :--- |
| Plaintext | Content anyone can read |
| Ciphertext | Content after encryption |
| Key | The secret value that steers encryption |
| Encrypt, decrypt | From plaintext to ciphertext, and back |
| Cipher | The transformation rule, public to all |
| Cryptanalysis | Finding the plaintext or key without being given it |
| Key space | The number of possible keys |

**Kerckhoffs's principle** (19th century) says a system must stay secure even when the enemy knows everything about it except the key. That is why standards such as AES are published for the whole world to attack. A product boasting "our own top-secret algorithm" is a warning sign, not a strength.

## 2. Three families

| Family | Keys | Good at | Chapter |
| :--- | :--- | :--- | :--- |
| Secret key (symmetric) | One key shared by both sides | Fast encryption of large volumes | 2 |
| Public key (asymmetric) | A pair: public and private | Exchanging keys with strangers, signing | 3, 5 |
| Hash function | No key | A fingerprint of data | 4 |

When a customer presses "Pay" at Little Lotus, all three work in under a second: public keys let the browser check the site and agree on a key; a secret key encrypts the card number on its way; a hash detects a single altered bit.

> [!EXAMPLE] Example 5: How long to try every key?
> **Data:** suppose a machine tries 1,000 billion keys a second, that is 10 to the power 12.
>
> **A 56-bit key (the old DES):** 2 to the power 56 = 7.2 × 10 to the power 16 keys, 72,000 seconds, or 20 hours.
>
> **A 128-bit key (AES):** 2 to the power 128 = 3.4 × 10 to the power 38 keys, about 1.1 × 10 to the power 19 years.
>
> **Conclusion:** each extra bit doubles the work. Against AES, criminals steal the key instead of guessing it.

## 3. The role, and its limits

Cryptography lets two people who have never met do business. Without it there would be no online cards, digital banking or e-contracts. But it does **not** stop a customer from sending a code to a fraudster, an employee with access from taking a screenshot, badly written software, or malware that was there before encryption. That is why this course studies cryptography in Chapters 2 to 6, then the rest of the wall in Chapters 7 and 8.

> [!TIP] Keys first, algorithms second
> When someone boasts "we use 256-bit AES", ask next: "where is the key, who can get it, and how often is it changed?"

> [!WARNING] A common mistake
> Inventing an algorithm or hiding the method and calling it security. Base64 or a reversed string is not encryption, because there is no key.

> Source: common knowledge on cryptography; the guessing speed is an assumption for comparison.`,"1amfmpvmjcm":`> Lesson question: **Mai has VND 60 million for security this year. Where should it go first?**

After this lesson, you can look for threats systematically with STRIDE, estimate yearly loss and choose a treatment with reasons *(CLO1, CLO2, CLO3)*.

## 1. STRIDE: six questions so nothing is missed

Draw the path of one order, then ask six questions at each point. STRIDE is made of six initials:

| Letter | Threat | On Little Lotus's checkout page |
| :--- | :--- | :--- |
| S | Spoofing an identity | Logging in with a stolen password |
| T | Tampering | Changing the price in the request to the server |
| R | Repudiation | "I never ordered this" |
| I | Information disclosure | Changing a number in the link shows someone else's order |
| D | Denial of service | Bots hold all stock in their carts |
| E | Elevation of privilege | A customer account opens the admin page |

## 2. Expected yearly loss

Multiply the loss of **one event** by the **number of events a year**. The result is the ALE (annualized loss expectancy). It is not exact, but it makes people state assumptions instead of arguing by feeling.

> [!EXAMPLE] Example 6: Two risks, VND 60 million
> **Customer accounts taken over:** VND 26 million per wave, about 4 waves a year: 26 × 4 = VND 104 million.
>
> **Ransomware:** VND 900 million per event, about once in 10 years: 900 × 0.1 = VND 90 million a year.
>
> **Measure 1:** login rate limits and two-factor login, VND 30 million a year, leaving 1 wave. It saves 78, net VND 48 million.
>
> **Measure 2:** separated backups and drills, VND 25 million a year, loss per event down to VND 200 million. It saves 90 - 20 = 70, net VND 45 million.
>
> **Conclusion:** both together cost VND 55 million, within budget. The expensive firewall can wait.

## 3. Four treatments

1. **Reduce:** add measures so it happens less or costs less.
2. **Avoid:** stop doing what creates the risk. Little Lotus does not store card numbers, so it cannot leak them.
3. **Transfer:** buy insurance or use a payment gateway. Money can be transferred; responsibility to customers cannot, not fully.
4. **Accept:** write who accepts, why, and the review date. Accepting without writing it down is forgetting.

> [!TIP] Use a range, not one number
> Estimate low, middle and high. If the conclusion is the same in all three, decide with confidence. If not, look for more data on that assumption.

> [!WARNING] A common mistake
> Buying equipment first and looking for the risk later. Sellers always have a fear to go with the product; an ALE table is a polite way to ask "how much is this fear worth?"

> Source: common knowledge on risk management; all amounts are assumed.

## Exercises and self-check

1. An employee sends the payroll to the whole company by mistake. Which property is broken, is it an attack or an accident, and is it a security incident?
2. A shop has 25 staff, each with a 4% chance of clicking. Compute the chance that at least one clicks.
3. A risk costs VND 40 million and happens 3 times a year. A measure costing VND 50 million a year cuts it to once. Is it worth it?

> [!NOTE] Answers
> Question 1: confidentiality; an accident, not an attack, but still a security incident to be handled. Question 2: 1 - 0.96 to the power 25 = 64%. Question 3: it saves VND 80 million, less 50 leaves VND 30 million, worth it if the figure of 3 times is credible.`,"27v8vsj465o":"Confidentiality",p6qqvwoomx:s,"26jcqwwo0h7":"Integrity",vfue18lv26:a,"1q6rfaam5vw":"Availability","11abubf0o5x":"Usable when needed","1wce5y656ka":"Non-repudiation","1cqiizel07m":'Someone who agreed cannot say "it was not me"',"10pjejsdjwz":"Passive attack","1s601nrrg7l":"Only listens and reads; prevented by encryption",y50r8t31ds:o,fomuxv5n5r:i,"10h1js1787u":"Spoofing, tampering, repudiation, disclosure, denial of service, elevation of privilege","8j13tke953":"Loss per event times events per year",vn9vskpruj:r,cboselg4cd:h,"1nszexv932a":"Encryption, hashing, signing","2copmfh12u8":"Confidentiality, integrity, availability",lyepqoogc2:c,"1420yd4ocnl":"Encryption, hashing and signing are tools; the three properties are the goals.","28ts68vu197":"What must stay secret under Kerckhoffs's principle?","28n47nek1h2":"The key","20wlqa65omf":"The name of the algorithm",kcyh94ipxz:l,"215wcwnt7tk":"The length of the ciphertext","29ndk8aetsr":"A good system stays secure when the opponent knows everything but the key.",ihmheq8m4t:d,"2amoq5pcc49":"Interception, breaking confidentiality",rkpz4i740x:u,dh3dn0e2la:m,kdls4mrn97:p,"2bdwtyuzxoj":"Why should interception be prevented rather than detected?",s4c5bxc5m2:y,"1vjrqv9ebuz":"Because it damages equipment","1ogsizhhbjv":"Because the law allows it",fkxb3oq7bn:g,jo9qwyqfs0:f,"1vbyl04w48x":"In the DBIR 2026, which factor was present in 62% of breaches?",rvxxckvq6s:w,k6m47j5h1i:b,o9q4tt99aa:k,"22nawe26wkp":"The human element","17olca1kkc9":"Phishing, reused passwords and mistakes all belong to the human element.",fmlpkypy7c:v,"2yghv3kp71":"4.38","25jr4qkpac2":"8.76","2bmv9par7d1":"43.8","1nwq787m9mq":"8,760 × 0.5% = 43.8.",adoa7oj33q:A,"25qxjgmedbe":"VND 40 million","1gca17akpxu":"VND 75 million","2aqsuowik7w":"VND 65 million","1kkd3ryhk5y":"VND 15 million","1t2d4e3xqwg":"Before: 100; after: 25; saved 75; less the cost of 35 leaves 40.","1gjvqrecgy3":"Adding 10 bits to a key multiplies the number of keys to try by how much?","6zpnmppkda":"1,024","1sv64esbijk":"Each bit doubles the number of keys: 2 to the power 10 = 1,024.","26ub88xtjqk":`> Lesson question: **what can a 12-hour clock teach us about cryptography?**

After this lesson, you can encrypt and decrypt with the shift and Affine ciphers, compute an inverse mod 26 and show the weakness *(CLO1)*.

## 1. Why still study classical ciphers?

The ciphers in the first five lessons of this chapter are **no longer secure**; a computer breaks them in an instant. We study them because each teaches a lesson that AES still uses: substitution, permutation, long keys, mixing many characters. The syllabus calls the chapter "secret key" because sender and receiver share one key.

A shared convention: number the letters A = 0, B = 1, up to Z = 25. "Mod 26" is the remainder after dividing by 26, like a clock: past 25 you return to 0.

## 2. The shift cipher

Choose a key k. Encrypt: C = (P + k) mod 26. Decrypt: P = (C - k) mod 26. With k = 3 this is the Caesar cipher. The word LOTUS with k = 3 becomes ORWXV: L (11) becomes O (14), O (14) becomes R (17), and so on.

Only 25 keys are useful. An attacker tries them all by hand in minutes.

## 3. The Affine cipher: add multiplication

The key is a pair (a; b). Encrypt: C = (a × P + b) mod 26. To decrypt you must "divide" by a, that is multiply by the **inverse** of a: the number that gives 1 when multiplied by a, mod 26. The inverse exists only if a shares no factor with 26, so a has just 12 values: 1, 3, 5, 7, 9, 11, 15, 17, 19, 21, 23, 25.

> [!EXAMPLE] Example 1: Encrypting SHOP with the key (5; 8)
> **Into numbers:** S, H, O, P = 18, 7, 14, 15.
>
> **Compute 5 × P + 8:** 98, 43, 78, 83; mod 26 gives 20, 17, 0, 5, which is URAF.
>
> **Decrypt:** the inverse of 5 is 21, because 5 × 21 = 105 = 4 × 26 + 1. The letter U (20): 21 × (20 - 8) = 252, 252 mod 26 = 18, which is S.
>
> **Conclusion:** there are 12 × 26 = 312 keys. More than 25, but a computer tries them in under a thousandth of a second.

## 4. Breaking Affine with two letters

Affine is even weaker than the number 312 suggests. Guess two letter pairs (say the most common ciphertext letter stands for E) and you have two linear equations in a and b, solved at once. The lesson: **a simple linear formula hides nothing**. That is why AES includes a step that is deliberately non-linear.

> [!TIP] Finding an inverse without tricks
> In Python, pow(5, -1, 26) returns 21. By hand, write 27, 53, 79, 105 (adding 26 to 1 each time) until one divides by a.

> [!WARNING] A common mistake
> Choosing a = 2 or a = 13. Two different letters then give the same ciphertext letter, and nobody can decrypt, not even you.

> Source: common knowledge on classical ciphers; examples re-run in Python 3.13.`,"2fd7izzk1in":`> Lesson question: **a cipher has more keys than there are grains of sand on Earth, so how can a student break it in an afternoon?**

After this lesson, you can carry out a substitution and a columnar transposition cipher and explain frequency analysis *(CLO1, CLO2)*.

## 1. The substitution cipher

The key is a shuffled alphabet: A becomes Q, B becomes M and so on. There are 26 × 25 × 24 × ... × 1 = 26! ways to shuffle, about 4 × 10 to the power 26. Trying them all is beyond any computer today.

But each letter always turns into **the same** letter, so the habits of the language still show. In English, E makes up about 12.7% of letters, T about 9.1% and Z under 0.1%. The analyst counts ciphertext letters, matches the most common with E, then follows the short words. This is **frequency analysis**, described by the Arab scholar Al-Kindi in the 9th century.

> [!EXAMPLE] Example 2: Counting letters in a ciphertext
> **Data:** a ciphertext of 400 letters. X appears 52 times, G 36 times, J once.
>
> **Sum:** X is 52 / 400 = 13%, G is 36 / 400 = 9%, J is 1 / 400 = 0.25%.
>
> **Conclusion:** try X as E and G as T first. Each correct guess narrows the rest; the number 26! is no help at all.

## 2. The transposition cipher

Substitution changes the letters and keeps their places. **Transposition** keeps the letters and changes their places. Write the plaintext in rows as long as the key, then read by column in the order the key gives:

\`\`\`text
Plaintext  MOVE STOCK TODAY      key  4 2 1 3
Rows                                  M O V E
                                      S T O C
                                      K T O D
                                      A Y X X   (X fills the gap)
Read column 1, 2, 3, 4                VOOX OTTY ECDX MSKA
\`\`\`

How to recognize it: letter frequencies in the ciphertext look just like ordinary language (apart from a few filler X's), because no letter was replaced.

## 3. Join the two ideas

Substitution gives **confusion**: it is hard to see how the key relates to the ciphertext. Transposition gives **diffusion**: the trace of one letter spreads over many places. Claude Shannon showed in 1949 that a strong cipher needs both, repeated over many rounds. AES follows exactly that recipe with 10 rounds or more.

> [!TIP] Identify a cipher in a minute
> Count letters. If frequencies look like English, it is transposition. If there are peaks at odd letters, it is substitution. If flat, it is Vigenere or a modern cipher.

> [!WARNING] A common mistake
> Believing that "many keys" means "secure". A large key space is necessary but not enough: there must also be no shortcut faster than trying them all.

> Source: common knowledge on classical ciphers; the English letter frequencies are rounded figures common in textbooks.`,"11yre53vbq2":`> Lesson question: **how can the same letter E become five different letters?**

After this lesson, you can encrypt and decrypt with Vigenere, explain why it resists letter counting and what defeats it *(CLO1)*.

## 1. The key is a word

Write the key repeatedly under the plaintext. Each key letter is its own shift: C = (P + K) mod 26, where K is the key letter right below. It is several shift ciphers interleaved.

\`\`\`text
Plain    S  E  N  D  M  O  N  E  Y  N  O  W
         18 4  13 3  12 14 13 4  24 13 14 22
Key      L  O  T  U  S  L  O  T  U  S  L  O
         11 14 19 20 18 11 14 19 20 18 11 14
Sum      29 18 32 23 30 25 27 23 44 31 25 36
Mod 26   3  18 6  23 4  25 1  23 18 5  25 10
Cipher   D  S  G  X  E  Z  B  X  S  F  Z  K
\`\`\`

The two plaintext E's (positions 2 and 8) become S and X. On the other hand, both Z's in the ciphertext come from O, because both met the key letter L. A trace remains, only harder to see.

> [!EXAMPLE] Example 3: Decrypting two letters
> **First letter:** D (3), key L (11): 3 - 11 = -8, add 26 to get 18, which is S.
>
> **Fifth letter:** E (4), key S (18): 4 - 18 = -14, add 26 to get 12, which is M.
>
> **Conclusion:** whoever has the key only needs subtraction. There are 26 to the power 5 = 11,881,376 five-letter keys: many for a person, few for a machine.

## 2. Why the "unbreakable" cipher broke

Vigenere was called "the unbreakable cipher" for almost three centuries. Its weakness is that the key **repeats**. If a common group of letters meets the same stretch of key twice, the ciphertext repeats too. The distance between repeats is a multiple of the key length. The Kasiski method (1863) works like this:

1. Find repeated three-letter groups in the ciphertext and measure the distances.
2. Take common divisors of the distances to guess the key length.
3. Split the ciphertext into columns. Each column is a simple shift cipher, solved by counting.

> [!EXAMPLE] Example 4: Guessing the key length
> **Data:** three repeats are 45, 60 and 75 letters apart.
>
> **Sum:** the greatest common divisor of 45, 60, 75 is 15. So the key length is 3, 5 or 15.
>
> **Conclusion:** try 5 first: split into 5 columns, and if each shows clear peaks like English, the guess is right.

## 3. What if the key never repeats?

With a truly random key, as long as the message and used only once, the cipher becomes **unbreakable**, even for unlimited computers. That is the one-time pad. But to send 1 GB you must first hand over 1 GB of key. All of modern cryptography is a way of living with that fact: use a short key to generate a long stream that looks random.

> [!TIP] A phrase, not a word
> Vigenere's lesson still holds for passwords: length matters more than odd symbols. Four random words are harder to guess than one word with strange characters.

> [!WARNING] A common mistake
> Using the same key stream for two messages. Subtract the two ciphertexts and the key vanishes, leaving the difference of two plaintexts. This mistake breaks modern ciphers too.

> Source: common knowledge on classical ciphers; examples re-run in Python 3.13.`,"1x85m1jtyww":`> Lesson question: **if each cipher letter depends on two plain letters, does counting still work?**

After this lesson, you can encrypt and decrypt a 2 × 2 Hill cipher by hand and check whether a matrix can be a key *(CLO1)*.

## 1. Encrypting in blocks

Lester Hill (1929) proposed encrypting **blocks of letters** instead of single ones. With blocks of 2, the key is a 2 × 2 matrix K. Each pair of numbers is multiplied by K and reduced mod 26. It was the first use of linear algebra in cryptography and an ancestor of today's block ciphers.

\`\`\`text
K = | 3  3 |      C1 = (3*P1 + 3*P2) mod 26
    | 2  5 |      C2 = (2*P1 + 5*P2) mod 26
\`\`\`

> [!EXAMPLE] Example 5: Encrypting SHOP
> **Pair SH = (18; 7):** 3 × 18 + 3 × 7 = 75, 75 mod 26 = 23 (X); 2 × 18 + 5 × 7 = 71, 71 mod 26 = 19 (T).
>
> **Pair OP = (14; 15):** 3 × 14 + 3 × 15 = 87, 87 mod 26 = 9 (J); 2 × 14 + 5 × 15 = 103, 103 mod 26 = 25 (Z).
>
> **Conclusion:** SHOP becomes XTJZ. Change one letter of a pair and both cipher letters change; that is diffusion.

## 2. Decrypting needs the inverse matrix

Three steps:

1. **Determinant:** 3 × 5 - 3 × 2 = 9. The key works only if the determinant shares no factor with 26.
2. **The inverse of 9 mod 26** is 3, because 9 × 3 = 27.
3. **Swap the diagonal, change the sign of the other two, multiply by 3**, then take mod 26:

\`\`\`text
K inverse = 3 * |  5 -3 | mod 26 = | 15 17 |
                | -2  3 |          | 20  9 |
Check X T = (23, 19):
  15*23 + 17*19 = 668  mod 26 = 18  (S)
  20*23 +  9*19 = 631  mod 26 =  7  (H)
\`\`\`

## 3. The fatal weakness

Counting single letters no longer works, and counting pairs is much harder. But Hill is entirely **linear**. An attacker who knows two pairs of plaintext and ciphertext, for example by guessing that letters start with "DEAR", can set up equations and compute K. This is a **known-plaintext** attack. A modern cipher must hold even when the attacker has billions of such pairs.

> [!TIP] Check the key before encrypting
> Compute the determinant first. If it is even or divisible by 13, discard the matrix, because decryption will be impossible.

> [!WARNING] A common mistake
> Multiplying the wrong way round. Here K multiplies a **column** (P1; P2). Some books multiply a **row** by K and get another result. State the convention in your work.

> Source: common knowledge on classical ciphers; examples re-run in Python 3.13.`,"1ii1z3cbwti":`> Lesson question: **how could a soldier in a trench, with no machine, encrypt a message in two minutes?**

After this lesson, you can build a Playfair square, encrypt a short sentence and compare the classical ciphers covered *(CLO1, CLO4)*.

## 1. Build the square

Write the keyword in a 5 × 5 square without repeated letters, then fill in the rest of the alphabet. I and J share a cell to make 25. With the keyword LOTUS:

\`\`\`text
L O T U S
A B C D E
F G H I K        (I and J share one cell)
M N P Q R
V W X Y Z
\`\`\`

## 2. Three rules for each pair

Split the plaintext into pairs. If a pair has two equal letters, insert X between them; if one letter is left over, add X at the end.

1. **Same row:** take the letter to the right of each, wrapping to the start.
2. **Same column:** take the letter just below, wrapping to the top.
3. **Different row and column:** the two letters are corners of a rectangle; take the other two corners, each letter keeping its own row.

> [!EXAMPLE] Example 6: Encrypting PAY SHOP
> **Pairs:** PA, YS, HO, PX (X added because one letter was left).
>
> **Rectangles:** PA becomes MC, YS becomes ZU, HO becomes GT.
>
> **Same column:** PX becomes XT, since below P is X, and below X we wrap up to T.
>
> **Conclusion:** the ciphertext is MCZUGTXT. The receiver works backwards: left instead of right, up instead of down; the rectangle rule stays the same.

Playfair was used by the British army from the late 19th century to the First World War. There are 25 × 24 = 600 different pairs, so counting is harder, yet a patient person can still break it with a few hundred letters.

## 3. The classical ciphers compared

| Cipher | Keys | Broken by | Lesson still in use |
| :--- | ---: | :--- | :--- |
| Shift | 25 | Trying all keys | There must be enough keys |
| Affine | 312 | Two equations | Avoid linear formulas |
| Substitution | 26! | Counting letters | Many keys are not enough |
| Vigenere | 26 to the power n | The repeating key | Never reuse a key stream |
| Hill | Very large | Known plaintext | Mix whole blocks |
| Playfair | Very large | Counting pairs | Bigger blocks are harder to count |

> [!TIP] By hand first, by machine second
> Do one four-letter word by hand for each cipher, then check it in CrypTool-Online or a few lines of Python. Where you go wrong is where you learn.

> [!WARNING] A common mistake
> Forgetting to split doubles. CALL must be split as CA, LX, L..., not CA, LL; the square has no rule for two equal letters.

> Source: common knowledge on classical ciphers; examples re-run in Python 3.13.`,"24qnusjh6i6":`> Lesson question: **two shops both use AES, so why is one safe and the other exposed?**

After this lesson, you can describe AES in terms of blocks and rounds, tell ECB, CTR and GCM apart and choose a correct configuration *(CLO1, CLO2, CLO4)*.

The syllabus stops at classical ciphers. This lesson was added because every online transaction you make today uses a modern secret-key cipher, usually AES.

## 1. AES in one minute

AES (a NIST standard since 2001) encrypts blocks of **128 bits**, or 16 bytes, with a key of 128, 192 or 256 bits over 10, 12 or 14 rounds. Each round has four steps, and you have met the idea behind all of them:

| Step | What it does | Classical relative |
| :--- | :--- | :--- |
| SubBytes | Replaces each byte using a non-linear table | Substitution |
| ShiftRows | Rotates the rows | Transposition |
| MixColumns | Multiplies each column by a matrix | Hill |
| AddRoundKey | Mixes in the round key | Vigenere |

> [!EXAMPLE] Example 7: Change one digit: how much changes?
> **Experiment:** encrypt two orders that differ in one digit, "PAY 00100000 VND" and "PAY 00100001 VND", with the same 128-bit AES key.
>
> **Result:** the two ciphertexts differ in 65 of 128 bits, or 50.8%.
>
> **Conclusion:** this is the avalanche effect: each ciphertext bit looks like a coin toss. Frequency counting has nothing left to count.

## 2. Modes of operation: where mistakes happen

AES encrypts only 16 bytes. Longer data need a **mode of operation** to link the blocks.

- **ECB** encrypts each block alone. Two equal blocks give two equal ciphertexts, so the shape of the data shows. Do not use it.
- **CTR** turns AES into a key stream generator. It is fast and hides the shape, but an attacker can alter the ciphertext without the receiver knowing.
- **GCM** is CTR plus a 16-byte authentication tag. Change one bit and decryption fails. It is the usual choice in TLS today.

\`\`\`text
ECB   block 1 "PAY 00100000 VND"  d487cec3d052247e58e0be1d95c19da8
      block 2 "PAY 00100000 VND"  d487cec3d052247e58e0be1d95c19da8
CTR   attacker flips 1 byte of the ciphertext, without the key
      sent "PAY 100000 VND"   received "PAY 900000 VND"
GCM   same attack             decryption stops: InvalidTag
\`\`\`

These three results come from a real run with Python's cryptography library. The CTR line is the scariest: **encryption without authentication can turn 100 thousand into 900 thousand**.

## 3. A configuration for Little Lotus

1. Use AES-256-GCM or ChaCha20-Poly1305 through a well-known library.
2. The nonce must be different for every encryption with the same key. A repeated nonce in GCM destroys security.
3. Keep the key outside the source code, in a key store, with an owner and a rotation schedule.

> [!TIP] Three questions for the technical team
> "Which mode?", "how is the nonce made?", "where is the key?" You need not be a programmer to ask, and a hesitant answer tells you to look closer.

> [!WARNING] A common mistake
> Copying sample code from the web that says ECB, or has the key written in the program. It works, and because it works nobody looks again.

> Source: common knowledge on AES and modes of operation; results run on 27/12/2026.

## Exercises and self-check

1. Encrypt the word SALE with the Affine cipher and the key (7; 3).
2. Can the matrix with first row 4, 3 and second row 2, 5 be a Hill key?
3. Encrypt the word LOTUS with Vigenere and the key SEN.

> [!NOTE] Answers
> Question 1: 25, 3, 2, 5, which is ZDCF. Question 2: the determinant 14 is even and shares the factor 2 with 26, so no. Question 3: 3, 18, 6, 12, 22, which is DSGMW.`,"2gg8xmc0ol6":"Shift cipher","1xv7qzyrwuu":"Affine cipher","1zu49oplmao":"Inverse mod 26","1p3uf8zezgr":"The number that times a leaves 1; exists only if a shares no factor with 26","1j6jn89wmwt":"Frequency analysis","1k33nj4o6w2":"Counting letters to break substitution","1hq0aagsmfl":"The Kasiski method","1ooerxgqaea":"Finds the Vigenere key length from distances between repeats","3qyzfa4104":"Hill cipher","1wqmhav5a82":"Multiplies blocks of letters by a matrix, mod 26","1j13dxlnwt":"Confusion and diffusion","24yoym5n1n2":"Hide the link to the key; spread the trace of each letter","18z92jdagl4":"Equal blocks give equal ciphertext; do not use",lfr3lk4ssj:S,ioubswk3dd:T,ykju0wok36:x,"1cdy0hfeyhs":"No key is needed","1jm9bm24ugt":"Sender and receiver share one key","23rrj7y94sd":"Each person has a pair of keys","268eh69d46p":"That is why it is also called symmetric; key pairs belong to public-key cryptography.",fsk5t5bq7s:C,fyrlpmy4e1:E,ik9limn4lc:L,"1vr2wiocywo":"Substitution",eglgzffl7b:q,er9rewb69s:D,"7wnsacn3zf":"Because computers can try all 26! keys",ax7pzkd6yz:P,"1p1u890w4hf":"Because the key is too short to remember","21a7c4d0y5j":"Because the ciphertext is longer than the plaintext","1fenzonggi2":"Frequency analysis is a shortcut that needs no key search.","1oljmp1g0gq":"Which Affine key cannot be used?","1uuyqce8c3a":"The number 4 shares the factor 2 with 26, so it has no inverse and decryption is impossible.","1fugom0sz0c":"A system encrypts card data with AES-ECB. What should you advise?",oplz8hq7z4:I,"4c4hxz4hez":"Move to the Hill cipher","23i0lm0h80d":"Encrypt with ECB twice","2b4i5q3swgv":"Move to AES-GCM with a nonce that never repeats","3u1dua8hpd":"ECB reveals equal blocks; GCM hides the shape of the data and detects tampering.","1x3pkrf5a8o":"Encrypt the letter T (19) with the Affine key (3; 10). Which number results?","2ekajoq4kyh":"3 × 19 + 10 = 67; 67 - 2 × 26 = 15, the letter P.","1ewyxvc81vl":"A Hill key has first row 3, 3 and second row 2, 5. What does the pair (1; 2) become?","2fjj83449ih":"In a Vigenere ciphertext the repeats are 24, 36 and 60 letters apart. Which key length fits?","1gqsbnlktz3":"The key length must be a common divisor; the greatest is 12, and 6 divides 12.","8xops0smh0":`> Lesson question: **two strangers talk in a crowded market; how can they end up sharing a secret?**

After this lesson, you can explain why public keys are needed, count the keys to manage and compute one Diffie–Hellman exchange *(CLO1)*.

## 1. The key distribution problem

With secret keys, each pair of people needs its own key, delivered beforehand over a safe channel. For n people that is n × (n - 1) / 2 keys.

> [!EXAMPLE] Example 1: How many keys for 1,000 people?
> **Secret keys:** 1,000 × 999 / 2 = 499,500 keys, each delivered in person.
>
> **Public keys:** one pair per person, 1,000 pairs in all. Public keys simply go on a notice board.
>
> **Conclusion:** Little Lotus cannot meet 48,000 customers to hand over keys. Without public keys there is no e-commerce.

## 2. One pair of keys, two jobs

In 1976 Whitfield Diffie and Martin Hellman published the idea: each person has a **public key** for the whole world and a **private key** kept alone. The two are linked by an operation that is easy forwards and very hard backwards.

| Job | Which key | Picture it as |
| :--- | :--- | :--- |
| Send Mai a secret | Mai's public key | A mailbox: anyone can post, only Mai opens |
| Mai signs a contract | Mai's private key | A seal: only Mai has it, all recognize it |

## 3. Diffie–Hellman with small numbers

The customer and the shop both know p = 47 and g = 5; so does the whole market.

\`\`\`text
Customer picks secret a = 12       Shop picks secret b = 31
A = 5^12 mod 47 = 18  ----18---->
                      <---39-----  B = 5^31 mod 47 = 39
39^12 mod 47 = 14                  18^31 mod 47 = 14
           shared secret = 14 (never sent)
\`\`\`

An eavesdropper sees 47, 5, 18, 39 but must find a such that 5 to the power a leaves 18 mod 47. With small numbers 46 tries are enough. With numbers of 2,048 bits nobody knows how to do it in reasonable time. This is the **discrete logarithm problem**.

## 4. Hybrid encryption: use both

Public keys are slow. On a test server on 27/12/2026, one core did 3,742 RSA 2,048-bit private operations a second, at most 190 bytes each, about 0.7 MB a second. The same machine ran AES-256-GCM at about 15,400 MB a second, more than 20,000 times faster.

So practice always uses **hybrid encryption**: public keys only agree on a short AES key, then AES does the rest. TLS, messaging apps and encrypted email all work this way.

> [!TIP] One sentence to remember
> Encrypt with the **receiver's** key, sign with the **sender's** key. Mixing these up is the most common exam mistake.

> [!WARNING] A common mistake
> Receiving a public key by message and trusting it at once. Diffie–Hellman does not tell you who you are talking to: someone in the middle can exchange keys with both sides. The certificates in Chapter 6 solve this.

> Source: common knowledge on public-key cryptography; speeds measured with OpenSSL 3.0.13.`,zyaxrm1bpc:M,c7spizf0pg:W,kenj6how7c:N,ulr87iopb:O,"1okgd9d2u5d":"Secret keys for n people","2070eq43if7":"Diffie–Hellman","1upby5b0uck":"Two strangers build a shared secret over a public channel","2bim2pyemjo":"RSA public key","26qobxosex6":"The pair (n; e), with n = p × q","2ao2qdvyt4l":"RSA private key","2cr6jz4uhz9":"The d for which e × d leaves 1 mod phi(n)",wfz6yznwh3:R,"2f0yjg4x5l1":"Computes large powers by writing the exponent in binary","4tpqwscwbx":"Fixed point","8zb9w9o54v":"A message that encrypts to itself","1yq154vuieo":"Random padding for RSA encryption","749eabbfx":"Hybrid encryption",uxxoiyps26:j,o8zrmjqq9k:z,d4s2mu43os:V,ueasbpxp2j:H,"2zbvf7n3ue":"To send Mai a secret, which key do you encrypt with?","23b6527pfbf":"Your private key","1okwfyttgyx":"Mai's private key",r6do93bexu:G,"2eebcg2wfj8":"Your public key",limoxr48um:B,"26zd10lxthc":"On which hard problem does RSA rest?",to6gh35j6t:F,fr3ttybkyo:X,"4gna44socl":"Counting letter frequencies",scq2efoa76:K,"29wpujkwyg0":"Whoever factors n can compute phi(n) and then the private key.","9kpbx6lzsi":"Why does TLS not encrypt all data with RSA?","1gkah19aorz":"Because RSA is banned",r0dhoieinf:Y,"2fp4qsfpefa":"Because RSA cannot decrypt","1rnslwd6wnb":"Because RSA needs the internet","21dwm1mt5y7":"Public keys only agree on a key; the data go to AES or ChaCha20.",jgvd7vbied:U,"1azx45wrup3":"The key is too short","2evt691gbwj":"The speed is too low",jqi6u3h1lh:Q,giq9gl0ijt:_,"15y8mxux92v":"The random part makes each encryption different, so guessing and comparing fails.","12yexd5y8r6":"Which statement on quantum computers and cryptography is right?",xnjapjz9wn:$,"19ig9q43074":"They break only the Caesar cipher","18chy2g0at":"They make hash functions useless","17tpywp12if":"They threaten RSA and ECDSA more than 256-bit AES","1pbusplm8bt":"Shor's algorithm targets factoring and discrete logarithms, not AES.",g2x1t9ajta:J,"23qmxxl0iop":"1,600",wh2o4q51oa:Z,"8vtdgy5tb5":"RSA with p = 5, q = 11, e = 3. What is the private key d?","1zhi1cbz78s":"A Rabin system has n = 77. What does M = 20 encrypt to?",y5ifo32hyw:ee,"1jpx5fhzpe6":"Attitude and participation (CLO3)","1x72umrrt2q":"Active, on time, clear division of work, respect for other views.","13xlvjxlk4c":"Discussion skills (CLO3)","10tm1iadv5f":"Clear talk, listening, answers based on sources read; everyone speaks.",zskrlup69c:ne,"18f1ufa8mvs":"A sourced timeline, confirmed facts kept apart from guesses, a correct risk table, three measures that suit a small shop.","3uxrfej0dv":`> Lesson question: **how can you tell that a 2 GB download was not altered by reading only 64 characters?**

After this lesson, you can state the three properties of a cryptographic hash, classify hash functions and work out the effort to find a collision *(CLO1)*.

In the syllabus this chapter shares its title with chapters 5 and 6 ("Hash functions and digital signatures"). The course separates them so they are easier to follow: Chapter 4 is hash functions, Chapter 5 is signature schemes, Chapter 6 is use and law.

## 1. A fingerprint for data

A **hash function** takes data of any length and returns a **short string of fixed length**. SHA-256 always returns 256 bits, written as 64 hexadecimal characters. The same input always gives the same output. There is no key, and it **cannot be reversed**: hashing is not encryption.

\`\`\`text
PAY 1200000 VND
  b2b7df500fe95647de445b501376c4ae
  145c90ad76d0f1ab24c8abc82d574e0e
PAY 1200001 VND
  21e34667b02640a52789eb1e63cb598d
  0673d101335ecf4dba0b566de4c65b55
\`\`\`

The two orders differ by one digit; the hashes differ in 136 of 256 bits, about half.

## 2. Three security properties

| Property | Meaning | If it fails | Effort for n bits |
| :--- | :--- | :--- | :--- |
| One-way (preimage resistance) | Given h, x cannot be found | Passwords read back from hashes | 2 to the power n |
| Second-preimage resistance | Given x, no other y has the same hash | A signed contract swapped for another | 2 to the power n |
| Collision resistance | No pair x, y with the same hash can be found | Prepare two contracts, sign one, show the other | 2 to the power n/2 |

Collisions **always exist**, because infinitely many inputs share finitely many outputs. "Collision resistant" means nobody can **find** one in reasonable time.

## 3. The birthday paradox

> [!EXAMPLE] Example 1: Why is the last entry n/2?
> **Data:** a class of 23 people, a year of 365 days.
>
> **Sum:** there are 23 × 22 / 2 = 253 pairs. The chance that no pair shares a birthday is 49.3%, so at least one does: 50.7%.
>
> **Apply to hashes:** a collision appears after about the square root of the number of values. For 64 bits, about 2 to the power 32 = 4,294,967,296 tries; a machine doing 1 billion a second finds one in just over 4 seconds.
>
> **Conclusion:** to be safe at the 128-bit level against collisions, the output must be 256 bits long. That is where SHA-256 gets its size.

## 4. Classification

- **Unkeyed (MDC,** modification detection code): anyone can compute it. Used to check files and as the first step of digital signatures.
- **Keyed (MAC,** message authentication code): only holders of the shared key can compute it. Used to know a message came from the right partner. Lesson 4.4 covers HMAC.

> [!TIP] Check a download
> On Windows type certutil -hashfile filename SHA256, on a Mac shasum -a 256 filename. Compare with the value on the official page, and take that value from a different source than the file.

> [!WARNING] A common mistake
> Posting a file and its hash side by side on one server and feeling safe. Whoever can change the file can change the hash. To stop tampering you need a key or a signature.

> Source: common knowledge on hash functions; hashes computed in Python 3.13.`,"21b9e4m3ci2":`> Lesson question: **if you already have a good encryption machine, can it be turned into a fingerprint machine?**

After this lesson, you can describe the Merkle–Damgård iteration, write three single-length MDC formulas and explain why double length is needed *(CLO1)*.

## 1. Hashing block by block

Long data are cut into blocks x1, x2, ... A **compression function** mixes the current block with the previous result: H1 from H0 and x1, H2 from H1 and x2, to the last block. H0 is a public constant. The last block always contains the message **length**. This chain is the Merkle–Damgård construction, used in MD5, SHA-1 and SHA-2.

## 2. Single-length MDCs

Take an existing block cipher E as the compression function. "Single length" means the hash is **as long as one block** of the cipher. The + sign below is XOR, bitwise addition:

\`\`\`text
Name                  Formula                          key is
Matyas-Meyer-Oseas    H[i] = E(H[i-1]; x[i]) + x[i]     H[i-1]
Davies-Meyer          H[i] = E(x[i]; H[i-1]) + H[i-1]   x[i]
Miyaguchi-Preneel     H[i] = E(H[i-1]; x[i])            H[i-1]
                             + x[i] + H[i-1]
(E(key; data) = encrypt data with key)
\`\`\`

The extra addition at the end matters. Without it anyone could decrypt backwards, because the key of that step is not secret. The addition makes the function one-way.

> [!EXAMPLE] Example 2: Matyas–Meyer–Oseas with two-digit numbers
> **Toy cipher:** E(k; x) = (7 × x + 3 × k) mod 100, addition mod 100, H0 = 0. The message is three blocks: 12, 35, 20.
>
> **Block 1:** 7 × 12 + 3 × 0 = 84; 84 + 12 = 96.
>
> **Block 2:** 7 × 35 + 3 × 96 = 533, remainder 33; 33 + 35 = 68.
>
> **Block 3:** 7 × 20 + 3 × 68 = 344, remainder 44; 44 + 20 = 64.
>
> **Change the first block to 13:** repeat the three steps: 4, then 92, then 36.
>
> **Conclusion:** a change in the first block travels to the end, 64 becomes 36. But with only 100 values, about 12 messages are enough for a likely match.

With the real Matyas–Meyer–Oseas formula on AES, the orders "PAY 1200000 VND" and "PAY 1200001 VND" give two unrelated 128-bit values, starting 8f4552... and 897bdd....

## 3. Double-length MDCs

When these formulas appeared, the common block cipher was DES with 64-bit blocks. A 64-bit hash yields a collision after about 2 to the power 32 tries, far too few. The answer was **double length**: run two lines in parallel and join them, giving 128 bits.

- **MDC-2:** each block goes through two Matyas–Meyer–Oseas steps with different keys, then the **right halves are swapped**. Each block costs 2 encryptions.
- **MDC-4:** two MDC-2 rounds in a row for each block. It costs 4 encryptions, runs at half the speed and makes the compression function harder to attack.

\`\`\`text
MDC-2   x[i] --> E with key from A --> + x[i] --> [ C1 | C2 ]
        x[i] --> E with key from B --> + x[i] --> [ D1 | D2 ]
        next A = [ C1 | D2 ]     next B = [ D1 | C2 ]
\`\`\`

> [!EXAMPLE] Example 3: Double the length, how much more work?
> **Data:** a machine doing 1 billion hashes a second.
>
> **Sum:** 64 bits need 2 to the power 32 tries, just over 4 seconds. 128 bits need 2 to the power 64 = 1.8 × 10 to the power 19 tries, about 585 years.
>
> **Conclusion:** doubling the length **squares** the work. Yet 1,000 such machines finish in under 8 months, so 128 bits are no longer enough today.

You will rarely meet MDC-2 in a new system. The value of this lesson is the idea: inside, SHA-256 is also a block cipher in Davies–Meyer mode, only with a cipher designed for hashing.

> [!TIP] Remember the three with one question
> "Is the data block the key or the plaintext?" In Davies–Meyer it is the key. In the other two it is the plaintext.

> [!WARNING] A common mistake
> Confusing an MDC with a MAC. An MDC has no secret key: the keys in the formulas above are public values from the previous step. It detects change; it does not prove who sent the data.

> Source: common knowledge on block-cipher hashes; AES values computed in Python 3.13.`,"1z4efxq2q3y":`> Lesson question: **how does a hash function "die"?**

After this lesson, you can choose a suitable hash, spot systems still using MD5 or SHA-1 and name uses of hashing in e-commerce *(CLO1, CLO2, CLO4)*.

## 1. Status table

| Function | Length | Status | Use for |
| :--- | ---: | :--- | :--- |
| MD5 (1992) | 128 bit | Broken: collisions in seconds on a home computer | Nothing related to security |
| SHA-1 (1995) | 160 bit | Broken: a real collision published in 2017 | Replace now |
| SHA-256 (2001) | 256 bit | Secure | The default choice |
| SHA-512 (2001) | 512 bit | Secure | 64-bit servers, long-lived signatures |
| SHA-3 (2015) | 224 to 512 bits | Secure, a different design | A fallback for SHA-2 |

SHA-3 does not use Merkle–Damgård but a "sponge": it absorbs data and squeezes out the result. NIST chose it in an open contest so that if SHA-2 ever fails, the world has a quite different family ready.

## 2. How does a collision hurt?

In 2008 a research team used an MD5 collision to create a fake certification authority certificate able to impersonate any website. In 2012 the Flame malware used a similar trick to fake a Windows update. In 2017 Google and the CWI institute published two different PDF files with the same SHA-1 value. Each time the world took years to finish replacing the hash. The advice: change when a hash begins to crack, do not wait until it shatters.

> [!EXAMPLE] Example 4: Recognize a hash by its length
> **Data:** an old Little Lotus database has a column of 32 hexadecimal characters, one starting with e10adc39.
>
> **Sum:** each hexadecimal character is 4 bits: 32 × 4 = 128 bits, the length of MD5. SHA-1 has 160 / 4 = 40 characters, SHA-256 has 256 / 4 = 64.
>
> **Conclusion:** the string e10adc39... is the MD5 of "123456". A search engine finds it at once. Khoi must change how passwords are stored this week.

## 3. Six places where hashes work

1. **Digital signatures:** sign the hash instead of the whole file, see Chapter 5.
2. **File checks:** know that a downloaded update is intact.
3. **Finding duplicates:** two identical product photos have the same hash.
4. **Tamper-evident logs:** each line holds the hash of the line before, so changing one breaks the chain. Blockchains use this idea.
5. **Locking third-party scripts:** the browser runs a file only if its hash matches the one in the page (SRI).
6. **Authentication tags and passwords:** with a key or salt added, the subject of the next lesson.

> [!TIP] List the hashes in use
> Search the source code and settings for md5 and sha1. For each hit ask: is it for security or only to find duplicates? Only the first group is urgent.

> [!WARNING] A common mistake
> Hashing phone numbers and calling them anonymous. There are only a few hundred million possible numbers; a machine tries them all in a second. They remain personal data.

> Source: common knowledge on hash standards and published collisions.`,"1qevn08qhn7":`> Lesson question: **your server receives "order 17 has been paid". Who said so?**

After this lesson, you can verify a notice with HMAC and design a correct way to store passwords *(CLO1, CLO4)*.

The syllabus mentions only unkeyed hashes. These two uses were added because every shop meets them in its first week.

## 1. HMAC: a hash with a key

The payment gateway reports results by calling an address on Little Lotus's server. Anyone who knows the address can call it. So both sides hold a shared secret key, and each notice carries an HMAC tag computed from the key and the content:

\`\`\`text
HMAC(K, m) = H( (K xor opad) || H( (K xor ipad) || m ) )

notice  order=17&amount=350000
tag     939f004ac2de28db6101d08a63bdc004...  accepted
notice  order=17&amount=035000   (changed on the way)
tag     caf13cc5888a44af...  does not match, rejected
\`\`\`

The two nested hashes are not decoration. If you simply hash the key followed by the content with SHA-256, an attacker can **append** data at the end and continue to a valid tag without the key. HMAC prevents that.

HMAC gives integrity and authenticity between two parties. It does **not** give non-repudiation: both hold the key, so neither can prove to a third person who made the tag.

## 2. Storing passwords: four generations

| Method | When the database leaks |
| :--- | :--- |
| Plain text | Everything is lost at once |
| Fast hash, no salt | Looked up in ready-made tables; equal passwords fall together |
| Fast hash with salt | Each person must be attacked separately, but quickly |
| Slow hash with salt: Argon2id, scrypt, bcrypt | Good passwords survive |

**Salt** is a random string, different for each person, stored openly beside the hash. With salt, two customers who both use "123456" have different values, and ready-made tables are useless.

> [!EXAMPLE] Example 5: Slowness is a feature
> **Data:** an 8-character password of lowercase letters and digits: 36 to the power 8 = 2.82 × 10 to the power 12 options. Suppose the attacker's machine tries 10 billion SHA-256 a second but only 1,000 a second with a slow hash.
>
> **Fast hash:** 282 seconds, under 5 minutes to try them all.
>
> **Slow hash:** 2.82 billion seconds, about 89 years.
>
> **On the shop's side:** one login with scrypt took 0.28 seconds on the test machine. Customers do not notice.
>
> **Conclusion:** for the same password, the storage method decides whether the account falls in 5 minutes or in a lifetime.

## 3. Rules for Little Lotus

1. Store passwords with Argon2id, or bcrypt if that is all the platform offers. Do not write your own.
2. Refuse passwords found in leaked lists, rather than forcing special characters.
3. Move to the new hash gradually: on each correct login, recompute and overwrite.
4. Compare HMAC tags in constant time, and ship only when the tag is right, the amount is right and the order was not already processed.

> [!TIP] A sign of bad storage
> If "forgot password" emails your old password back, the site stores passwords in readable form. Change that password everywhere else.

> [!WARNING] A common mistake
> Shipping as soon as the customer's browser shows "payment successful". That page is on the customer's device and can be edited. Trust only the HMAC-signed notice from the gateway's server.

> Source: common knowledge on HMAC and password storage; HMAC tags and scrypt time measured in Python 3.13; attack speeds are assumed.

## Exercises and self-check

1. With the toy cipher of Lesson 4.2, hash the two-block message 10 and 25, H0 = 0.
2. A hash is 40 hexadecimal characters long. Which function is it, and should it be used?
3. About how many tries does a collision take for an 80-bit hash? How long at 1 billion a second?

> [!NOTE] Answers
> Question 1: H1 = 70 + 10 = 80; H2: 175 + 240 = 415, remainder 15, plus 25 gives 40. Question 2: 40 × 4 = 160 bits, SHA-1; no longer for security. Question 3: 2 to the power 40, about 1.1 × 10 to the power 12 tries, some 18 minutes.`,"1amni71c9go":"Hash function",rm7co9xjya:te,obs1giho1m:se,"15nyio47ien":"Nobody can find two inputs with the same hash","17h5yuoiv2d":"Birthday paradox","1hpat01tuyp":"An n-bit hash resists collisions only to 2 to the power n/2","22k36wb5pjn":"Unkeyed hash that detects changes","1ay47ojaah5":"Hash with a shared key that authenticates the source","1iutpdqt661":"Encrypt the data block under the previous result, then add the block",nnwrkufvg4:ae,x5krc4r3lp:oe,gqby7sn8a6:ie,"1909iwj4yp3":"A slow hash for storing passwords",o5h1lhqy4h:re,"3bl7y8ovzr":"It can be reversed with a key","14o0y28en31":"The output is as long as the input",y6bylkrha1:he,"1d1fa2jqe1w":"Each run gives a different result",d58notecbd:ce,"1sy8m3itvf7":"How does an MDC differ from a MAC?","1bxz5eua9tz":"An MDC has no secret key","1986b7pmhs7":"An MDC is longer",y0z6cl6hx3:le,"1yymsgcs1jg":"An MDC is only for passwords","2fngiid7714":"Without a key anyone can recompute it, so an MDC does not prove origin.",p90296cfa3:de,"1donez1iio4":"DES runs too fast","5n2zgyvcvh":"A 64-bit hash is too short against collisions","21scgja67wp":"There is no secret key","1392vcohq0g":"Long files cannot be hashed","2fvu226o0q1":"Two parallel lines give 128 bits, raising the collision effort from 2 to the power 32 to 2 to the power 64.",ygjqo1g2qt:ue,"1epkmstnacq":"AES encryption with the key in the source code",nfvn1yuqlo:me,"1qau6eja9q8":"MD5 twice",lvcn05s1y8:pe,"677xqibq4a":"Salt defeats ready-made tables, and slowness makes mass guessing too expensive.","20enid27ath":'The server receives "order paid". What must come first?',"2406t9kzze6":"Ship at once","1t92je4lw03":"Thank the customer","1a5jqfahtfu":"Delete the order","1oixpb0dkd9":"Recompute the HMAC and compare it with the tag",wodh22gjl9:ye,ep7yfy2lkv:ge,"1p2pvsevdkg":"2 to the power 10","175s55xqsed":"2 to the power 25","29m2b9gysf2":"2 to the power 50","4sc4wxzpma":"2 to the power 100","1h8styxgapv":"By the birthday paradox, take half the number of bits.","9lubkghvnr":"A password is a 6-digit PIN. A slow hash allows 1,000 tries a second. How long to try them all?","244uyi1foe8":"About 17 minutes",huva22rrma:fe,"25roia4catg":"About 1 year",skjnoksb5o:we,"13uoxhw6uv1":"1,000,000 / 1,000 = 1,000 seconds, almost 17 minutes. A slow hash cannot save a password that is too short.","1pn7q7xfti9":"A hash has 64 hexadecimal characters. How long is it in bits?","16hokn06l0g":`> Lesson question: **is a photo of a handwritten signature pasted into a Word file a digital signature?**

After this lesson, you can describe the three algorithms of a signature scheme, sign and verify with small RSA numbers and explain why we hash before signing *(CLO1)*.

## 1. What is a digital signature?

A **digital signature** is a number computed from the **content** of a document and the signer's **private key**. A picture of a handwritten signature can be cut and pasted by anyone and does not change when the text does. A digital signature is the opposite: change one comma and it fails, and it cannot be moved to another document.

A signature scheme has three algorithms:

1. **Key generation:** make a private key to sign and a public key to verify.
2. **Sign:** take the document and the private key, return the signature.
3. **Verify:** take the document, the signature and the public key, answer "valid" or "not".

## 2. Signing with RSA

Take the key pair of Chapter 3 but swap the order: sign with the private d, verify with the public e.

> [!EXAMPLE] Example 1: Mai signs the number 42
> **Keys:** n = 299, e = 5, d = 53.
>
> **Sign:** S = 42 to the power 53 mod 299 = 217.
>
> **Verify:** 217 to the power 5 mod 299 = 42, the same as the document, so it is valid. If someone changes the document to 43, the check still gives 42 and the change shows.
>
> **Conclusion:** only the holder of 53 can make 217, while the whole world can check it with 5.

## 3. Forging with one multiplication

Bare RSA has a dangerous habit: the signature of a product is the product of the signatures.

> [!EXAMPLE] Example 2: The attacker needs no private key
> **Ask for two harmless signatures:** Mai signs 3 and gets 87, signs 14 and gets 274.
>
> **Multiply:** 87 × 274 = 23,838; 23,838 mod 299 = 217.
>
> **Conclusion:** 217 is the signature of 3 × 14 = 42, a number Mai never agreed to sign. Worse: pick any S = 100, compute 100 to the power 5 mod 299 = 16, and you have a "document" 16 with a valid signature.

The fix is to **hash before signing**, with random padding (the PSS standard). The hash of a product is not the product of hashes, so the multiplication trick fails; and from an invented signature the attacker cannot find a document whose hash fits.

| | Encryption | Signing |
| :--- | :--- | :--- |
| The sender uses | The receiver's public key | Their own private key |
| The receiver uses | Their own private key | The sender's public key |
| Guarantees | Secrecy | Integrity, authenticity, non-repudiation |

> [!TIP] Signing does not hide
> Anyone can still read a signed document. To sign and hide, sign first, then encrypt both document and signature.

> [!WARNING] A common mistake
> Using one RSA key pair for both encryption and signing. With the bare formula, signing a "random number" for someone may be decrypting your own secret for them.

> Source: common knowledge on RSA signatures; examples re-run in Python 3.13.`,"1et95qv6pxd":`> Lesson question: **the same contract signed twice gives two different signatures; is that suspicious?**

After this lesson, you can make keys, sign and verify with ElGamal on small numbers and state the role of the random number k *(CLO1)*.

## 1. The idea and the keys

Taher ElGamal (1985) built signatures on the discrete logarithm problem you met in Diffie–Hellman. Everyone shares a prime p and a number g. Each person picks a private x and publishes y = g to the power x mod p.

## 2. Sign and verify

\`\`\`text
Sign h (the hash of the document):
  pick random k, no common factor with p-1, use once
  r = g^k mod p
  s = (h - x*r) * k^(-1)  mod (p-1)
  signature = (r; s)
Verify:
  g^h  must equal  y^r * r^s   (mod p)
\`\`\`

> [!EXAMPLE] Example 3: Signing the hash 20
> **Keys:** p = 47, g = 5, x = 9, y = 5 to the power 9 mod 47 = 40.
>
> **Pick k = 7:** r = 5 to the power 7 mod 47 = 11. The inverse of 7 mod 46 is 33, because 7 × 33 = 231 = 5 × 46 + 1.
>
> **Compute s:** 20 - 9 × 11 = -79, add 2 × 46 to get 13; 13 × 33 = 429, which leaves 15 mod 46. The signature is (11; 15).
>
> **Verify:** left side 5 to the power 20 mod 47 = 3. Right side: 40 to the power 11 mod 47 = 11, 11 to the power 15 mod 47 = 43, product 11 × 43 = 473, which leaves 3 mod 47. They match.
>
> **Conclusion:** the verifier never learns x = 9 or k = 7 and uses public numbers only.

## 3. Why does the check work?

The formula for s gives h = x × r + k × s mod p - 1. Put it in the exponent of g: g to the h = (g to the x) to the r × (g to the k) to the s = y to the r × r to the s. To forge, an attacker must know x or solve a discrete logarithm.

## 4. The number k: small but decisive

Because k is random, signing the same document twice gives two different signatures, both valid. That is normal. What is **not** normal is two signatures with the **same r**: it means k was reused, and the next lesson shows that a few sums then reveal the private key.

Compared with RSA, an ElGamal signature is twice as long as p and slower to verify because it needs three powers. In return it opened the way to a much more compact family, DSS and ECDSA.

> [!TIP] Two things, one name
> ElGamal has both an **encryption** system and a **signature** scheme, with different formulas. Add the word "signature" when you search.

> [!WARNING] A common mistake
> Computing s mod p instead of mod p - 1. Exponents cycle with period p - 1, so everything in the exponent is mod 46, not 47.

> Source: common knowledge on the ElGamal scheme; examples re-run in Python 3.13.`,"11oznlqvyzk":`> Lesson question: **a game console was unlocked worldwide because one number never changed. Which number?**

After this lesson, you can sign and verify with DSA on small numbers, recover the private key when k is reused and know which standards are current *(CLO1, CLO2)*.

## 1. DSS and DSA

**DSS** (Digital Signature Standard) is the name of the NIST **standard**, FIPS 186, dating from 1994. **DSA** is the first **algorithm** in it. DSA improves ElGamal: it still computes with a large prime p, but the exponents run in a small group of q elements. With a 2,048-bit p and a 256-bit q, the signature shrinks to 2 × 256 = 512 bits instead of 4,096.

\`\`\`text
Sign:    r = (g^k mod p) mod q
         s = (h + x*r) * k^(-1) mod q
Verify:  w  = s^(-1) mod q
         u1 = h*w mod q      u2 = r*w mod q
         v  = (g^u1 * y^u2 mod p) mod q     valid if v = r
\`\`\`

> [!EXAMPLE] Example 4: DSA with p = 47, q = 23
> **Keys:** g = 25, x = 9, y = 25 to the power 9 mod 47 = 2.
>
> **Sign h = 14 with k = 6:** 25 to the power 6 mod 47 = 18, so r = 18. The inverse of 6 mod 23 is 4. s = (14 + 9 × 18) × 4 = 704, which leaves 14 mod 23.
>
> **Verify:** w = 5 because 14 × 5 = 70 = 3 × 23 + 1. u1 = 70 mod 23 = 1, u2 = 90 mod 23 = 21. Compute 25 × 2 to the power 21 mod 47 = 18, equal to r. Valid.
>
> **Conclusion:** the signature (18; 14) is two numbers below q, although the arithmetic uses p.

## 2. Reuse k and lose the key

> [!EXAMPLE] Example 5: Compute the private key from two signatures
> **Public data:** h1 = 14 has the signature (18; 14); h2 = 3 has (18; 16). The two r values are equal, so k is the same.
>
> **Find k:** k = (h1 - h2) / (s1 - s2) = 11 / (-2) mod 23. The inverse of -2 (that is 21) is 11, so k = 11 × 11 = 121, remainder 6.
>
> **Find x:** x = (s1 × k - h1) / r = (84 - 14) / 18 = 70 / 18 mod 23. 70 leaves 1 and the inverse of 18 is 9, so x = 9.
>
> **Conclusion:** a few school sums, no supercomputer. In 2010 the software signing key of the PlayStation 3 leaked in exactly this way, because every signature used the same k.

Today's protection: derive k **from the private key and the hash** with a deterministic function (RFC 6979), or use EdDSA, which does this by design. Nothing depends on luck in the random generator.

## 3. DSS today

The current version is **FIPS 186-5**, issued in 2/2023. It keeps RSA and ECDSA, adds EdDSA and **no longer allows new signatures with DSA**; DSA may only verify signatures made earlier. So when the syllabus says "the DSS standard", read it as the whole set, and choose ECDSA or EdDSA for a new system.

> [!TIP] Put two signatures side by side
> When auditing a system that uses DSA or ECDSA, just look for two signatures with the same first half (the number r). A match is a red alert.

> [!WARNING] A common mistake
> Saying "DSA is safe because the key is long". A long key cannot save one careless k. In cryptography the fault is usually in the use, not in the mathematics.

> Source: [NIST, FIPS 186-5, 2/2023](https://csrc.nist.gov/news/2023/nist-releases-fips-186-5-and-sp-800-186); the rest is common knowledge, examples re-run in Python 3.13.`,"6t4es6lvgi":`> Lesson question: **why is the signature on your phone six times shorter yet as strong as RSA?**

After this lesson, you can add points on a small curve, sign and verify with ECDSA and compare sizes with RSA *(CLO1, CLO4)*.

## 1. A strange kind of "addition"

In cryptography an elliptic curve is the set of number pairs (x; y) that satisfy an equation mod p. We use the small curve y × y = x × x × x + 2x + 2 mod 17. Two points "add" to a third by a formula, and adding a point G to itself walks around a loop of 19 steps:

\`\`\`text
 1G=(5;1)    2G=(6;3)    3G=(10;6)   4G=(3;1)    5G=(9;16)
 6G=(16;13)  7G=(0;6)    8G=(13;7)   9G=(7;6)   10G=(7;11)
11G=(13;10) 12G=(0;11)  13G=(16;4)  14G=(9;1)   15G=(3;16)
16G=(10;11) 17G=(6;14)  18G=(5;16)  19G = start again (O)
\`\`\`

Given d, computing d × G is fast by repeated doubling. Given G and d × G, finding d means searching; on a 256-bit curve the Sun would burn out first. This is the elliptic curve discrete logarithm, much harder than the version for ordinary numbers, so keys can be far shorter.

## 2. ECDSA step by step

ECDSA is DSA with powers replaced by adding points.

> [!EXAMPLE] Example 6: Khoi signs an update
> **Keys:** private d = 7, public Q = 7G = (0; 6). The hash is h = 11.
>
> **Sign with k = 5:** 5G = (9; 16), so r = 9. The inverse of 5 mod 19 is 4. s = (11 + 7 × 9) × 4 = 296, which leaves 11 mod 19. The signature is (9; 11).
>
> **Verify:** w = 7 because 11 × 7 = 77 = 4 × 19 + 1. u1 = 11 × 7 = 77, remainder 1; u2 = 9 × 7 = 63, remainder 6. The point 1G + 6Q = 1G + 42G = 43G = 5G = (9; 16). Its first coordinate 9 equals r, valid.
>
> **Conclusion:** the verifier does not know 7 or 5 and only adds public points. They cannot see "43G" as we do, yet arrive at the same point.

## 3. Comparing with numbers

| | RSA 3,072 bit | ECDSA P-256 |
| :--- | ---: | ---: |
| Public key | 384 byte | 64 byte |
| Signature | 384 byte | 64 byte |
| Security level | 128 bit | 128 bit |

Speeds on the same machine on 27/12/2026: P-256 signed 52,922 times a second, RSA with 2,048 bits (weaker) only 3,742. Verification is the reverse: RSA 69,364, P-256 16,643. So things signed once and checked often, like root certificates, still often use RSA; phones and web servers that sign all the time use curves.

FIPS 186-5 also includes **EdDSA** (Ed25519): the same curve idea, with k derived automatically from the key and the document, so it cannot be reused by mistake. It is a good choice for new software.

> [!TIP] See a website's signature
> Click the icon beside the address in your browser, open the certificate details and find "Signature algorithm" and "Public key". Note them for three sites you use and compare.

> [!WARNING] A common mistake
> Picking your own curve parameters. A badly chosen curve can fall in minutes. Use only standard curves: P-256, P-384, Curve25519.

> Source: common knowledge on ECDSA; examples re-run in Python 3.13, speeds measured with OpenSSL 3.0.13.`,"1auocr8opvs":`> Lesson question: **if an email address were itself the public key, would we still need a key directory?**

After this lesson, you can explain Shamir's identity-based signature, check an Ong–Schnorr–Shamir signature and compute the gain of compression *(CLO1, CLO2)*.

## 1. Shamir: identity as the public key

The syllabus says "Shamir scheme" without saying which. The course uses the **identity-based signature** he proposed in 1984, because the idea is still in use. A trusted center has an RSA key (n; e; d). A person with identity i (say the hash of an email address) receives from the center the private key g = i to the power d mod n. After that anyone who knows the email can verify signatures without a directory.

\`\`\`text
Sign m:   pick random r;  t = r^e mod n
          f = hash(t, m);  s = g * r^f mod n
Verify:   s^e  must equal  i * t^f   (mod n)
\`\`\`

> [!EXAMPLE] Example 7: Signing with identity 42
> **Center:** n = 299, e = 5, d = 53, gives identity 42 the key g = 217.
>
> **Sign:** pick r = 2: t = 2 to the power 5 = 32. Suppose the hash is f = 3: s = 217 × 8 = 1,736, which leaves 241 mod 299.
>
> **Verify:** 241 to the power 5 mod 299 = 258, and 42 × 32 to the power 3 mod 299 = 258. They match.
>
> **Conclusion:** very convenient, but the center knows **everyone's** key and could sign for them. That suits a single company better than a whole country.

## 2. Ong–Schnorr–Shamir: fast, and broken

The OSS scheme (1984) needs only a few multiplications to sign and verify. The private key is k; the public key is n and h = -1/(k × k) mod n. To sign M, pick a random r and compute two numbers S1, S2; the verifier checks that S1 × S1 + h × S2 × S2 equals M mod n.

> [!EXAMPLE] Example 8: Checking an OSS signature
> **Key:** n = 299, k = 10, h = 296. Indeed 296 × 100 = 29,600, which leaves 298 mod 299, that is -1.
>
> **Signature of M = 42:** S1 = 21, S2 = 100.
>
> **Verify:** 21 × 21 = 441; 296 × 100 × 100 = 2,960,000; the sum 2,960,441 leaves 42 mod 299. Valid.
>
> **Conclusion:** very fast. But already in 1984 John Pollard found a way to solve this equation **without factoring n**, so anyone could forge. OSS is no longer used.

The lesson is worth more than the formula: trust a scheme only when breaking it **has been proved** as hard as a famous problem and many skilled people have tried for years.

## 3. Signatures with compression

"Compression" here means hashing the document first and signing the hash. Without it a long document must be cut into pieces, each signed separately.

> [!EXAMPLE] Example 9: Signing a 2 MB contract
> **Without compression:** 2,000,000 / 255 bytes a piece is 7,844 RSA 2,048-bit signatures. At 3,742 a second it takes 2.1 seconds and adds about 2 MB of signatures.
>
> **With compression:** hash once and sign once, a 256-byte signature, under a thousandth of a second for the signing.
>
> **Conclusion:** compression is also safer: with separate pieces, a criminal can reorder or drop some while each signature stays valid.

> [!TIP] Questions for an unfamiliar scheme
> "Which hard problem is it based on, who proved it, which standard includes it, how many years has it stood?" If one answer is missing, do not use it yet.

> [!WARNING] A common mistake
> Hashing with a weak function and signing with a strong key. A 4,096-bit RSA signature over an MD5 value can still be forged: the criminal only needs two documents with the same MD5.

> Source: common knowledge on signature schemes; examples re-run in Python 3.13.

## Exercises and self-check

1. With n = 299, e = 5, is the signature 87 valid for the document 3?
2. ECDSA on the curve of Lesson 5.4 with d = 3, k = 2, h = 5. Find r and s.
3. Two DSA signatures have the same r. What do you report and what do you ask for?

> [!NOTE] Answers
> Question 1: 87 to the power 5 mod 299 = 3, valid. Question 2: 2G = (6; 3), so r = 6; the inverse of 2 mod 19 is 10; s = (5 + 3 × 6) × 10 = 230, remainder 2; signature (6; 2). Question 3: report that k was reused and treat the private key as exposed; ask to revoke the certificate, make a new key and move to deterministic k.`,"1pim1ex5vnb":"Which key signs?","1af3w2n2n4d":"The signer's private key","1ktruscbu0p":"RSA signature","28nvrvkksim":"S = h to the power d mod n; check S to the power e mod n = h",ra76bahj29:be,"1adw0pdxef4":"The pair (r; s), based on discrete logarithms","259s13erleh":"The NIST signature standard, currently FIPS 186-5","1lxlzu9lvh0":"Reusing k","25jxp45ggyr":"Two signatures with the same r reveal the private key","1jmgikdxas3":"DSA on elliptic curves; a 256-bit key equals RSA with 3,072 bits",ghi4cc4e8h:ke,"11a5t5aiavz":"An email or name is the public key; a center issues the private key","247jf31pnd5":"Fast, but broken in 1984",xipf3o0y6w:ve,"1sxgvtc0ipb":"Hash the document first, sign the hash","2giz2fdirov":"Which key is needed to verify Mai's signature on a contract?","73rurzdicm":"The verifier's private key","1tcxrc7qs2v":"Anyone can verify, because the public key is published.",cdxfklvy7w:Ae,"1zldc4cme76":"Pollard found how to solve its equation without factoring.","28ikd300e8k":"Why hash the document before signing with RSA?","4mj88f7kji":"To hide the content",j1oao1az0m:Se,xbl21y15rl:Te,"1vs3c33r6uh":"To make the signature longer",y42si8uuvs:xe,"1i0eiuou7v4":"Under FIPS 186-5, what may DSA still be used for?","1krgrqdnvik":"Signing all new documents","295ah4f7lra":"Encrypting email","1fjsnxmhs7q":"Storing passwords","10cesmjrzqv":"Verifying signatures made earlier",al4f57qavn:Ce,q0v8cxsesu:Ee,"1xehrr6b93":"Ignore it, it is normal","1f5xurir3xa":"Sign both documents again with the old key","21r04r4rznd":"Add server capacity",i4snebijhr:Le,"1i2ox24bl53":"The same r means the same k; the private key can be computed from two public signatures.","224aoo6y5al":"RSA with n = 33, e = 3, d = 7. What is the signature of h = 2?",enyfzubjn5:qe,v0tyxfj3h6:De,u2e2ir2vfw:Pe,"3f45gnsubp":"A server signs 50,000 times a second with P-256 and each visit needs 1 signature. What share of capacity do 2,000 visits a second use?","170mu4olyc2":"0.4%",yq4j3i5syt:Ie,"1l2j5as4t8h":`> Lesson question: **does the padlock in the address bar mean the website is trustworthy?**

After this lesson, you can explain certificates and the chain of trust, read certificate errors and plan the life cycle of a key *(CLO1, CLO4)*.

## 1. The missing link

Chapter 5 verifies a signature **if** we hold Mai's true public key. But a criminal can offer a key and say "this is Mai's". A trusted third party must vouch for it. That party is a **certification authority** (CA), and its statement is a **digital certificate**: a file with the owner's name, public key, validity period and purpose, signed by the CA.

A root CA rarely signs directly. It signs an intermediate CA, which signs the website. The browser follows the chain back to a root CA already stored on the device. All the people, processes, software and rules around this are called the **public key infrastructure (PKI)**.

\`\`\`text
$ openssl verify -CAfile ca.crt shop.crt
shop.crt: OK
$ openssl verify shop.crt                      (root not trusted)
error 20: unable to get local issuer certificate
$ openssl verify -CAfile ca.crt -attime ... shop.crt  (60 days on)
error 10: certificate has expired
\`\`\`

These three results come from a real run with a test CA. When you see a certificate warning, tell apart: **unknown issuer** (maybe someone in the middle), **expired** (usually a forgotten renewal) and **wrong domain** (maybe a fake site).

> [!EXAMPLE] Example 1: How many renewals?
> **Data:** the maximum life of a public TLS certificate is 200 days from 15/3/2026, 100 days from 15/3/2027 and 47 days from 15/3/2029. Little Lotus has 6 subdomains.
>
> **Renewals a year:** 365 / 200 = 1.8; 365 / 100 = 3.7; 365 / 47 = 7.8. Times 6 domains: from about 11 to about 47.
>
> **Conclusion:** renewing by hand and memory is over. Automate it (the ACME protocol) and set an alert 14 days ahead.

## 2. What the padlock says and does not say

The padlock says only this: you have a private connection to **the exact domain** in the address bar. It does not say the people behind it are honest. A fake site "sen-nho-khuyenmai" can get a free certificate in a minute. Read the **domain name**, not the padlock.

## 3. The life of a key

| Stage | What to do | Common failure |
| :--- | :--- | :--- |
| Generate | Use the operating system's random source or an HSM | A key someone made up |
| Deliver and store | A key store readable only by the service that needs it | The key sits in code pushed to GitHub |
| Use | One job per key, with logs | One key for both test and live |
| Rotate | On schedule, and at once when its holder leaves | Nobody knows how |
| Revoke, destroy | Ask the CA to revoke, delete every copy | A copy remains in old email |

> [!TIP] Rehearse a key change
> Pick a minor key and change it at a quiet hour. If it takes over an hour or a call to someone who has left, you have just found your largest risk.

> [!WARNING] A common mistake
> Clicking "continue anyway" on a certificate warning on public wifi. That is exactly when the warning matters most.

> Source: [DigiCert on TLS certificate lifetimes](https://www.digicert.com/blog/tls-certificate-lifetimes-will-officially-reduce-to-47-days); openssl results run on 27/12/2026.`,"1qb0nc0em6h":`> Lesson question: **how many times today did you use a digital signature without knowing it?**

After this lesson, you can list uses of digital signatures, tell electronic from digital signatures and choose a suitable way to hold the key *(CLO1, CLO3, CLO4)*.

## 1. Electronic or digital?

An **electronic signature** is a broad legal idea: electronic data attached to a message to confirm the signer and their approval. A **digital signature** is one kind, using an asymmetric key pair. Every digital signature is electronic; the reverse is not true. Clicking "I agree", entering an OTP or drawing on a screen is not a digital signature.

## 2. Seven uses

| Use | Who signs | What the user gains |
| :--- | :--- | :--- |
| Opening an HTTPS site | The server and the CA | The right website |
| Updating an app | The developer | An update without added malware |
| E-invoice | The seller | An unaltered invoice |
| E-contract | The parties | Evidence in a dispute |
| Tax and insurance filing | The firm | No visit in person |
| Logging in with a passkey | Your phone | No password to leak |
| Business email (DKIM) | The mail server | Impostor mail is spotted |

Each time you read the news on your phone and update an app, you rely on dozens of digital signatures.

## 3. Where does the signing key live?

| Way | Strength | Weak point |
| :--- | :--- | :--- |
| USB token | The key never leaves the device | Lost, broken, lent out; awkward on phones |
| On the phone | Always with you, with biometrics | Must be reissued with a new phone |
| Remote signing | The key sits in the provider's secure hardware; sign from any device | Depends on the provider and on how it confirms the signer |

> [!EXAMPLE] Example 2: Are e-contracts worth it?
> **Data:** Little Lotus signs 40 contracts a month with suppliers and content creators. Paper costs VND 85 thousand each (printing, two-way courier, filing) and 6 days. Electronic costs VND 12 thousand and 1 day, plus a platform fee of VND 500 thousand a month.
>
> **Sum:** paper: 40 × 85 = 3,400; electronic: 40 × 12 + 500 = 980. Saving: VND 2,420 thousand a month.
>
> **Conclusion:** the money is modest, but 5 days less per contract lets campaigns start in season. Break-even is only 500 / 73, about 7 contracts a month.

## 4. Time stamps

A signature proves **who** signed, not **when**, because a computer clock can be changed. A **time stamp** is a trusted provider's signature over the document's hash and the current time. It does two things: it stops backdating, and it proves the document was signed **while the certificate was valid**, so the contract can still be verified years after the certificate expires.

> [!TIP] Check a signed PDF
> Open it in a PDF reader with a "Signatures" panel and check three things: the name in the certificate, whether the file changed after signing, and whether there is a time stamp. A printed copy cannot be verified.

> [!WARNING] A common mistake
> Giving your USB token and PIN to the accountant to "sign for me". Technically every document they sign is signed by you. Delegate in writing and get a separate certificate for the person.

> Source: [Law on Electronic Transactions, consolidated text, in Vietnamese](https://datafiles.chinhphu.vn/cpp/files/vbpq/2026/3/36-vbhn-vpqh.pdf), Article 3; contract costs are assumed.`,"1nkueauapgr":`> Lesson question: **is a contract digitally signed in Ha Noi valid in Berlin?**

After this lesson, you can compare how countries recognize electronic signatures and list steps before signing with a foreign partner *(CLO1, CLO2, CLO5)*.

## 1. Three approaches

- **Open, technology-neutral:** the law only says a signature may not be denied just because it is electronic; courts weigh its strength. The United States takes this path.
- **Prescriptive:** only one state-licensed technology is recognized. Many countries began this way.
- **Two-tier:** any electronic signature can serve as evidence, while a high-assurance kind is **automatically equal to a handwritten one**. The European Union, Singapore and today's Viet Nam are close to this group.

## 2. A comparison

| Place | Main law | Point to remember |
| :--- | :--- | :--- |
| European Union | The eIDAS Regulation, amended by Regulation 2024/1183 from 20/5/2024 | Three levels: simple, advanced, qualified (QES). A QES equals a handwritten signature in 27 countries |
| United States | The ESIGN Act of 2000 and the model UETA of 1999, adopted by 47 states | No required technology; wills and some notices may be excluded |
| China | The Electronic Signature Law | Valid, but Dropbox (3/2025) notes that courts still rely heavily on paper |
| Singapore | The Electronic Transactions Act | A secure e-signature is presumed equal to handwriting; wills and land sales are excluded |
| Japan | The Electronic Signature and Certification Business Act of 2000 | Some signatures need certification by a government-approved body |

Europe is taking another step: by the end of 12/2026 each member state must offer a **digital identity wallet**, with free qualified signatures for individuals outside professional use; many businesses must accept the wallet from the end of 12/2027. Anyone selling to Europe should follow this.

## 3. Signing with a foreign partner

No treaty makes every signature valid everywhere. Work in this order:

1. **Is this type of contract excluded?** Land, wills and notarized papers usually have their own rules.
2. **Choose the governing law and the place for disputes**, and write them in.
3. **Add a clause accepting e-signing:** kind of signature, platform, how to verify, who keeps the original.
4. **Ask a lawyer in the other country** when the value is large. One consultation costs less than one lawsuit.

> [!EXAMPLE] Example 3: Little Lotus signs with a German distributor
> **Case:** a distribution contract worth VND 1.8 billion a year. The partner uses a qualified signature (QES), Mai a Vietnamese public digital signature.
>
> **Analysis:** in Germany Mai's signature is not automatically a QES, so it counts only as evidence. Vietnamese law (Article 27) lets the Vietnamese side choose to accept a foreign signature and bear responsibility for that choice.
>
> **Conclusion:** both agree to sign on one platform that issues a QES to each signer, state it in the contract and keep both the verification log and the time stamp.

> [!TIP] Read a law like a returns policy
> Look for three things: scope, exceptions and conditions for protection. Read the rest when needed.

> [!WARNING] A common mistake
> Thinking "legally valid" means "sure to win in court". The law only guarantees that the signature is not thrown out; you still have to prove who signed and that the content is intact.

> Source: [Dropbox, 3/2025](https://www.dropbox.com/resources/electronic-signature-laws-around-the-world-a-look-at-esignature-laws-by-country); [Adobe on Singapore, 7/2026](https://helpx.adobe.com/legal/esignatures/regulations/singapore.html); [Garrigues on the European identity wallet](https://www.garrigues.com/en_GB/garrigues-digital/european-digital-identity-wallet-now-has-timetable-tasks-be-completed-december). This lesson is for study, not legal advice.`,zr8mf1m8ub:Me,"1xi0vu5fe0x":"Digital certificate","1kuernox2jk":"A file binding an owner to a public key, signed by a CA","2404xz52bdx":"Certification authority, the trusted third party","1qggtv8vq8w":"People, processes, software and rules around public keys","1y8vyvuj0it":"Revocation","16yh26iz9gm":"Ending validity early, for example when a key leaks","1jjz2coo0tv":"Time stamp",xdflp7bdxh:We,"9mf3u8ruz9":"Electronic signature","1pdinccquqi":"A broad legal idea that includes digital signatures","21rece9c102":"The European qualified signature, equal to handwriting","1kpgc3oxgsg":"Article 23 of Law 20/2023",vy1v7px2qw:Ne,l8a4piotma:Oe,ect1ocru53:Re,"37vk8tp8nr":"What does a digital certificate confirm?","1lkmg9e9mm6":"The website sells good products","5mynnykzba":"The computer has no virus",e288h1e0or:je,c3ulwjvlmn:ze,"1kooy36czen":"The CA signs the link between a name and a public key.",h6m0re8id8:Ve,"1jc3o9uekkd":"The same as a person's signature on paper","22qp90y7j9s":"Usable only inside a company",n7qq6i0z1b:He,"2266wum3lvu":"Valid for only 24 hours","1pdb4d9mzqb":"This is stated in Article 23.","1msj6yrdj24":"The padlock looks normal but the domain is unfamiliar. What should you conclude?","1hcrmpksmnr":"The site is safe because of the padlock","1mro5nhnc8l":"The connection is private, but maybe with a fraudster","4xb0y56qoo":"The computer is broken","10m3wsqscb4":"The CA went bankrupt","16xkb564btu":"A certificate only vouches for the domain; fake sites get certificates too.","3388xt819s":"Why should a long contract carry a time stamp?",jopw5x1ec6:Ge,r4faq3n1hd:Be,"1cgxyas3k80":"To prove it was signed while the certificate was valid","2712fznp10s":"A subscriber certificate lasts at most 3 years, while a contract may run longer.",d43kyp3e5w:Fe,"1k780z1dzhv":"Wait until the cause is found","7o0wliwkr5":"Change the wifi password",kyyx8mve90:Xe,"1hbhnu2436t":"Ask the provider to suspend the certificate","11l8c8gidgs":"Every minute of delay gives the criminal another chance to sign as you.",mj3lo1mgnt:Ke,o0sncv7crq:Ye,"2253agt0b2a":"About 16","1p3m7brxzbp":"About 62",oriz072kc0:Ue,kvo1pur3uf:Qe,o9s4agqaea:_e,"14qxwprgcgc":"Signed on 1/4/2028","1ddewfvurm9":"Signed on 1/4/2025","24bgistl333":"Signed on 1/6/2028","1k73vksbv93":"Signed on 1/4/2029",vs36ik245y:$e,h7rq5vfl9t:Je,"27bb9jh4rlq":"Slide design (CLO3)","134zxqz1ie8":"Little text, clear diagrams, titles that state findings.","18hr713q1da":"Content (CLO1, CLO2, CLO5)","25wlwmmmico":"Correct on technique and law, three benefits with numbers, three risks with mitigation, concrete advice.",amcofgb8yv:Ze,"2au5aziie1j":"A working demo of signing and verifying, a backup copy, no private key exposed.","19yu3h1oeml":"Delivery and answers (CLO3)",l4eu0wbnis:en,rq09c0uvks:nn,"1p6vzqs8zz6":"15 minutes, within 1 minute either way.","19gn3i2ics6":`> Lesson question: **in the half second before a page appears, what did the browser and the server say to each other?**

After this lesson, you can describe the TLS 1.3 handshake and the role of each building block, and judge a website's TLS settings *(CLO1, CLO4)*.

## 1. SSL is dead, the name lives on

Netscape made **SSL** in the mid 1990s so that people would dare to type card numbers on the web. In 1999 the protocol was rewritten and renamed **TLS**. SSL 2.0, SSL 3.0, TLS 1.0 and TLS 1.1 all have weaknesses and are retired. Today only **TLS 1.2** and **TLS 1.3** should be used. When someone sells an "SSL certificate", they mean a TLS certificate under the old name.

## 2. A handshake in one round trip

\`\`\`text
Browser                                      Server
  ClientHello: random number,
  ciphers it knows, DH share    -------->
                                <--------  ServerHello: DH share
                                           {Certificate}
                                           {CertificateVerify: signature}
                                           {Finished: HMAC}
  {Finished: HMAC}              -------->
  {Order, password, ...}        <------->  {Web page}
  { } = already encrypted
\`\`\`

| Step | Building block | Learned in |
| :--- | :--- | :--- |
| Agree on a session key | Diffie–Hellman on elliptic curves | Chapters 3 and 5 |
| Prove it is the right server | Certificate and digital signature | Chapters 5 and 6 |
| Confirm nobody altered the handshake | HMAC | Chapter 4 |
| Carry the data | AES-GCM or ChaCha20-Poly1305 | Chapter 2 |

A new session key is made for each connection and erased afterwards. So even if someone records the traffic today and obtains the server's private key next year, they still cannot read it. This property is called **forward secrecy**.

> [!EXAMPLE] Example 1: How much faster is TLS 1.3?
> **Data:** one round trip between a 4G phone and the server takes 80 milliseconds. TLS 1.2 needs 2 handshake round trips, TLS 1.3 needs 1. Both need 1 more for TCP.
>
> **Sum:** (1 + 2) × 80 = 240; (1 + 1) × 80 = 160 milliseconds. It is 80 milliseconds faster, or 33%.
>
> **Conclusion:** this security upgrade also makes the site faster. Safety does not always cost convenience.

## 3. What does TLS not protect?

TLS protects data **on the way**. On arrival it is opened. Malware on the server, an exposed database, an employee copying the customer list to a private laptop or a fake site with a real certificate are all outside its reach. So "the site has HTTPS, therefore it is safe" is true only in small part.

A configuration checklist for the shop:

1. Turn off every version below TLS 1.2.
2. Redirect every http address to https and turn on **HSTS**, so browsers remember never to connect the old way.
3. Certificates renew themselves, with an alert 14 days ahead.
4. Use TLS between the application and the database too.

> [!TIP] One question for your provider
> "What grade does our site get on a public TLS test, and why is it not an A?" Test only your own site or one you are allowed to test.

> [!WARNING] A common mistake
> Letting the mobile app "ignore certificate errors" for easy testing and forgetting to remove it. Then any public wifi can stand in the middle.

> Source: common knowledge on TLS; the 80 millisecond delay is assumed.`,"1izuv7d3nko":`> Lesson question: **when you pay by card, does the shop need to know the card number?**

After this lesson, you can compare SET with 3-D Secure, explain tokens and PCI DSS and read payment data to decide when to require authentication *(CLO1, CLO2, CLO4)*.

## 1. SET: a fine design that nobody used

In 1996 Visa and Mastercard, with Microsoft, IBM, Netscape and VeriSign, introduced **SET**. Its best idea was the **dual signature**: the buyer hashes the order and the card data separately, joins the two hashes and signs once. The shop sees only the order and the bank only the card, yet both can check that the two parts belong together.

SET failed because it asked **buyers** to install wallet software and hold their own certificates. Shops and banks had to upgrade together. Meanwhile, typing a card number over SSL was "good enough". The lesson for every security project: what is hard to use will not be used.

## 2. 3-D Secure: ask the right person at the right time

Visa began **3-D Secure** in 1999 and the other card schemes followed. The "3-D" means three domains: the issuing bank, the merchant's bank and the infrastructure between. The first version popped up a password window and many people left their carts. Version 2, published by EMVCo in 2016, sends risk data along (device, address, history). Ordinary payments pass **silently**; only unusual ones must be confirmed in the banking app.

> [!EXAMPLE] Example 2: What do Little Lotus's data say?
> **Three days of simulated data:** 1,703 approved card payments. With 3-D Secure: 1,003 payments, 1 chargeback. Without: 700 payments, 31 chargebacks.
>
> **Rates:** 1 / 1,003 = 0.10%; 31 / 700 = 4.43%.
>
> **Careful:** 27 of the 31 chargebacks came from two attacks. Without them the group with no 3-D Secure still has 4 / 663 = 0.60%, about 6 times as high.
>
> **Conclusion:** turn on 3-D Secure for unusual and large orders. Do not claim "3-D Secure cuts fraud 44 times", because the two groups of buyers were not alike to begin with.

## 3. What you do not hold you cannot lose: tokens

**Tokenization**: the payment gateway keeps the real card number and gives the shop a meaningless code that works only for that shop. Little Lotus stores this token so customers can buy again in one tap. A thief who takes Little Lotus's database can spend nothing. Apple Pay and Google Pay use the same principle.

**PCI DSS** is the card industry's set of requirements for anyone who stores, processes or transmits card data. If you never touch card numbers, your share of it shrinks greatly. Version 4.0.1 has two notable requirements for payment pages: list and approve every **script** on the page (6.4.3) and detect **unauthorized changes** (11.6.1). The reason: criminals plant a small script on the payment page to copy card numbers as they are typed, known as web skimming.

| Way to accept cards | Where the number goes | Burden on the shop |
| :--- | :--- | :--- |
| Redirect to the gateway | The gateway only | Smallest |
| Gateway frame inside your page | The gateway, surrounded by your page | Medium; keep the page's scripts clean |
| Your own card form | Your own server | Very large, not for a small shop |

## 4. Bank transfer and QR codes in Viet Nam

Most of Little Lotus's orders are paid by QR or cash on delivery. The risks differ: a QR code pasted over, a fake transfer screenshot, a buyer tricked into paying an account posing as the shop. Protection: generate a **dynamic QR** with the amount and order number, confirm an order only when **the bank reports the credit** and never from a screenshot, and publish a single account name. On the bank's side, Circular 50/2024 (as amended) sets the authentication method by type of transaction, so a customer may need a face scan for a large sum.

> [!TIP] Three questions before adding a script to the payment page
> Who is responsible for this script? Does the payment page really need it? What if its supplier is attacked? Most advertising scripts have no business on the card step.

> [!WARNING] A common mistake
> Staff asking customers to send a card photo or CVV by message "to help with payment". No shop may keep a CVV, and the inbox is the first place a thief reads.

> Source: [TechTarget on SET](https://www.techtarget.com/news/Secure-Electronic-Transaction-SET/838811/); [Entersekt on the history of 3-D Secure, 5/2024](https://www.entersekt.com/resources/a-history-of-3-d-secure-creating-workabl); [Report URI on PCI DSS 4.0.1](https://blog.report-uri.com/pci-dss-4-0-1-and-requirements-6-4-3-and-11-6-1-what-changed-for-payment-page-scripts/); [LuatVietnam, consolidated bank authentication rules, in Vietnamese](https://luatvietnam.vn/tai-chinh/van-ban-hop-nhat-25-vbhn-nhnn-2026-quy-dinh-an-toan-bao-mat-dich-vu-truc-tuyen-nganh-ngan-hang-431744-d5.html).`,ndfun606o0:tn,"2etbfy1c19k":`> Lesson question: **if a fraudster builds a perfect copy of a site and you type both password and OTP, what could still save you?**

After this lesson, you can classify authentication factors, compare OTP with passkeys and choose methods for customers, staff and administrators *(CLO1, CLO4)*.

## 1. Three different questions

- **Identification:** who do you say you are? (user name)
- **Authentication:** prove it. (password, fingerprint, key)
- **Authorization:** what may you do? (view orders, export data)

Proof comes in three kinds: **something you know** (password), **something you have** (phone, security key), **something you are** (fingerprint, face). Multi-factor authentication (MFA) needs at least two **different** kinds. A password plus a secret question is still one kind.

## 2. How does an OTP work?

**TOTP** is the 6-digit code in an authenticator app: the server and the phone share a secret key, both compute the HMAC of the current 30-second interval number and keep 6 digits. It is the HMAC of Lesson 4.4. With the sample key of RFC 6238 and interval number 1, the course's program gives exactly 287082.

> [!EXAMPLE] Example 4: Guessing a 6-digit code
> **Data:** there are 1,000,000 codes. The system locks after 5 wrong tries.
>
> **Sum:** the chance for one account: 5 / 1,000,000 = 0.0005%. But trying all 48,000 Little Lotus accounts gives 48,000 × 5 / 1,000,000 = 0.24 accounts, so about one hit in every four such waves.
>
> **Conclusion:** with **no lock**, 1,000 tries a second give 30,000 in 30 seconds, a 3% chance. Limiting attempts matters as much as code length.

## 3. A ladder of safety

| Method | Stops leaked passwords | Stops fake sites | Weak point |
| :--- | :--- | :--- | :--- |
| Password only | No | No | Reused in many places |
| OTP by SMS | Yes | No | SIM takeover, malware reading messages |
| TOTP app | Yes | No | Tricked into reading out the code |
| Approve in an app | Yes | Partly | Spammed until you tap yes |
| Passkey, security key | Yes | Yes | The recovery process for a lost device |

A **passkey** is a Chapter 5 digital signature in your pocket. At sign-up the phone makes a key pair **for that domain only** and sends just the public key. At login the server sends a random number, the phone asks for your fingerprint and signs. A fake site has another domain, so the phone **finds no key** to sign with: even if you are fooled, there is nothing to hand over. A leak at the server reveals only public keys.

The FIDO Alliance (5/2026) estimates that 5 billion passkeys are in use; in its survey of 11,000 people in 10 countries, 75% had enabled at least one, and 47% were likely to abandon a purchase after forgetting a password. For a seller, easy login is revenue too.

## 4. Least privilege

Good authentication with excessive rights is still dangerous. The rule of **least privilege**: each person has only the rights the job needs, only while needed. Yen in customer service must **view** orders, not **export** 48,000 phone numbers. Review rights each quarter and close an account on the day someone leaves.

> [!TIP] The order to switch on
> Administrators and accountants get passkeys or security keys first, then all staff, and customers are invited last. Protecting the 5 most powerful accounts is worth more than 5,000 ordinary ones.

> [!WARNING] A common mistake
> A strict passkey login beside a "Forgot password" button that only asks for a birth date. Criminals pick the weakest door, and that is often the recovery process.

> Source: [FIDO Alliance, 7/5/2026](https://fidoalliance.org/fido-alliance-reports-accelerating-global-passkey-adoption-on-world-passkey-day-2026/); the rest is common knowledge.`,glvngjoce0:sn,"1lr91q7r0mb":"Today's secure connection protocol, successor of SSL","1wk0zo9xzq2":"Forward secrecy","18958komn3p":"A later leak of the server key does not open old traffic",wto45105n9:an,"29mw7kbhqi3":"The shop sees only the order, the bank only the card",v7ajxspemm:on,"17jg1ji544d":"Card token","1rgu9aq4v64":"A meaningless code standing in for the card number",qu66d372mx:rn,"27cbhy3geeh":"IDS versus IPS","1qx14dobkal":"IDS only alerts, IPS alerts and blocks","1uhp1im25h6":"Passkey","1py5o27dld6":"A key pair for each domain; resists fake sites","1st4pecdv8r":"Least privilege","159b0wb7rc8":"Only the rights needed, only while needed",n4dqhxrrfv:hn,"27cwhkxiia":"Which version should a website still use?",hs79iccaek:cn,"1pi1kx29f87":"Which authentication method resists fake sites?","4cy8rjoa3v":"A passkey tied to the domain","199pojen4kp":"A long password","1mxqvdcj2w7":"Password and OTP by SMS",dgys87nix:ln,"18mu1pdau5i":"A fake site has a different domain, so the device has no key to sign with.",wz1tdhe3ns:dn,t86gm09iu8:un,ent66e12oa:mn,"1ro4vnfzxup":"Because buyers had to install software and certificates",mfbt2acenh:pn,"17051px1y34":"The design was good but too hard to use and costly for everyone.","2be17seebdd":"A customer changes the price in the request from 420,000 to 1,000 and the order goes through. Where is the fault?","29i9cqq88ie":"The certificate has expired","11tc2ubv62g":"The customer's password is weak","2g7m9zskqxm":"The wifi is slow","1qkbgnjo4nk":"The server trusts data sent by the browser",gybnbavsvp:yn,"1c5j9gjnan3":"The accountant gets a voice message that sounds just like the director, asking for an urgent transfer. What should be done?","29vu0xoba5v":"Transfer at once, the voice matches",fzxx1cjl1h:gn,"9ug0pf3k0g":"Reply in the same chat to ask again",u4uc2gl535:fn,zziq16skl:wn,"12jfo2pl6iv":"Of 50,000 requests a day, 100 are attacks. The IDS catches 80% and wrongly flags 0.2%. About what share of alarms is real?","2bsa0ee0cvg":"99.8%",neigunivbp:bn,r4x4xguhit:kn,v856p9acr8:"0.6",er0j17mx8u:vn,"1diptrxnuf0":"200,000 × 3 / 1,000,000 = 0.6.",urpmaf5end:An,gapp9wdkok:Sn,vji03ouh1i:Tn,"194bwa1thjt":"7 times","21v8q48r711":"6 times","1ugoble5a2m":"0.1% and 0.6%; 0.6 / 0.1 = 6.","3mmb2b1j94":`> Lesson question: **if one number in an order is changed, will the signature notice? Try it yourself.**

After this lesson, you can encrypt, decrypt, hash, make keys, sign and verify a file yourself and explain every message *(CLO1, CLO3, CLO4)*.

## 1. Preparation

OpenSSL comes with Linux and macOS. On Windows install Git for Windows and open "Git Bash". If you cannot install anything, use the CyberChef page in a browser for hashing and encryption. **Use fake data only**; never put real passwords or customer data in an online tool. Work in pairs: one is the shop, the other the supplier.

\`\`\`text
$ printf 'order=17;amount=350000;pay_to=SEN NHO' > order.txt
\`\`\`

## 2. Encrypt with a password

\`\`\`text
$ openssl enc -aes-256-cbc -pbkdf2 -iter 600000 -salt \\
    -in order.txt -out order.enc -pass pass:demo-only
$ openssl enc -d -aes-256-cbc -pbkdf2 -iter 600000 \\
    -in order.enc -pass pass:demo-only
order=17;amount=350000;pay_to=SEN NHO
$ openssl enc -d ... -pass pass:wrong
bad decrypt
\`\`\`

Three things to notice. **-pbkdf2 -iter 600000** makes the machine do 600,000 rounds to turn the password into a key, which slows guessing. **-salt** adds 8 random bytes, so encrypting twice gives two different files. A 37-byte file becomes 64 bytes: 16 bytes of label and salt, then 48 bytes in three AES blocks.

## 3. Hash and compare

\`\`\`text
$ openssl dgst -sha256 order.txt
5e62c348561879ea21beedb1ca5de175 46e0b1cfdc20dfad7ec583e1255b6982
$ sed 's/350000/950000/' order.txt > fake.txt
$ openssl dgst -sha256 fake.txt
5b9c2acf385743e1244de1b42c61c408 f0ffcde9153b66fbcac22c29f1fd5340
\`\`\`

One digit changes and the fingerprint changes completely. (The value is printed in two halves for reading; the tool prints one line.) If yours differs, your file almost certainly has an extra newline at the end.

> [!EXAMPLE] Example 1: Why does the file become 64 bytes?
> **Data:** the content is 37 bytes; an AES block is 16 bytes; the header is 16 bytes.
>
> **Sum:** 37 / 16 = 2.3, rounded up to 3 blocks; 3 × 16 = 48; 48 + 16 = 64.
>
> **Conclusion:** encryption hides the content but still reveals the approximate **length**. An observer can tell a short message from a large file.

## 4. Sign and verify

\`\`\`text
$ openssl genpkey -algorithm EC \\
    -pkeyopt ec_paramgen_curve:P-256 -out shop.key
$ openssl pkey -in shop.key -pubout -out shop.pub
$ openssl dgst -sha256 -sign shop.key -out order.sig order.txt
$ openssl dgst -sha256 -verify shop.pub \\
    -signature order.sig order.txt
Verified OK
$ openssl dgst -sha256 -verify shop.pub \\
    -signature order.sig fake.txt
Verification failure
\`\`\`

You have just replayed Chapter 5: the private key stays with the shop, the public key and signature travel, and the version changed to 950,000 is caught at once. Swap roles and try three cases: sending someone else's public key by mistake; signing the same file again (a different signature, still valid); adding one space at the end of the file.

> [!EXAMPLE] Example 2: The problem of delivering the public key
> **Case:** you send shop.pub by email. A criminal controls the mailbox, swaps in another key and signs a fake order.
>
> **Analysis:** verification still says "Verified OK", because the signature matches the fake key.
>
> **Conclusion:** call and read each other the hash of shop.pub, comparing every character, or use a certificate from a trusted party (Lesson 6.1).

**What to keep from the lab:** a screenshot or command log, order.enc, order.sig, shop.pub and 150 words explaining the three cases. **Never hand in shop.key.** If you did, that is today's most valuable lesson: make a new key.

> [!TIP] Record commands and versions
> Run "openssl version" and copy it into your report. Results here come from 3.0.13. Other versions may word messages slightly differently.

> [!WARNING] A common mistake
> Typing a real password inside the command as in the example. The shell history keeps it. Outside class leave out "-pass" so the program asks for the password.

> Source: all commands were really run with OpenSSL 3.0.13 on 27/12/2026.`,"289ronl48yu":`> Lesson question: **the system already "locks after 5 failures", so how were 24 accounts opened in 40 minutes?**

After this lesson, you can use SQL or a spreadsheet to find anomalies in logs, tell attacks from normal users and compute the loss *(CLO2, CLO3, CLO4)*.

## 1. Two data files

Download [login_log.csv](https://staging-store.vneconomics.com/assets/secu01/login_log.csv) (4,996 rows: time, IP address, account, result, client) and [payments.csv](https://staging-store.vneconomics.com/assets/secu01/payments.csv) (2,035 rows). These are **simulated** data from 9 to 11/11/2026; the IP addresses come from ranges reserved for documentation and belong to nobody. The commands run in DuckDB; in a spreadsheet a Pivot Table gives the same results.

## 2. Step 1: look from afar

\`\`\`sql
SELECT ts::date AS day, count(*) AS logins,
       round(100 * avg((result = 'fail')::int), 1) AS fail_pct
FROM 'login_log.csv' GROUP BY 1 ORDER BY 1;
\`\`\`

| Day | Logins | Failure rate |
| :--- | ---: | ---: |
| 9/11 | 1,032 | 11.1% |
| 10/11 | 1,062 | 10.6% |
| 11/11 | 2,902 | 68.2% |

About 11% failures is normal: people forget passwords. The 11th is not. By hour, 2 a.m. has 1,904 logins with 98.6% failures, while the next busiest hour has only 101.

## 3. Step 2: who did it?

\`\`\`sql
SELECT ip, count(*) AS tries, count(DISTINCT account) AS accounts,
       round(100 * avg((result = 'fail')::int), 1) AS fail_pct
FROM 'login_log.csv' GROUP BY ip
HAVING count(DISTINCT account) >= 10
   AND avg((result = 'fail')::int) > 0.8;
\`\`\`

> [!EXAMPLE] Example 3: Why did account lockout not help?
> **Result:** exactly 40 IP addresses, 1,900 tries in 40 minutes, each account tried only **once**, 24 successes (1.3%).
>
> **Analysis:** the attacker does not guess one person's password. They hold a list of names and passwords leaked elsewhere (credential stuffing). The rule "lock after 5 failures" counts per account, so it never triggers.
>
> **Conclusion:** count **by source** as well: one IP trying 10 or more accounts with over 80% failures. This rule catches exactly the 40 IPs and nobody else.

**A trap:** if you count accounts only, you wrongly block address 203.0.113.10 with 70 accounts. But its failure rate is just 2.5%: it is an office building sharing one line. A good rule needs **two** signs at once.

## 4. Step 3: how much was lost?

> [!EXAMPLE] Example 4: Joining the two files
> **Taken-over accounts:** from 3 to 5 a.m. on the 11th, 15 orders worth VND 32,250,000 came from the strange IP range. Later 12 were charged back, a loss of VND 25,980,000.
>
> **Card testing:** the night before, 3 IP addresses tried 260 different cards in 25 minutes with amounts of VND 10 to 19 thousand, 91% declined.
>
> **Conclusion:** 25,980 / 28,744 = 90% of the chargeback money came from taken-over accounts. The hours between the password attack and the orders are when a good alert could have saved it.

**Your group's task:** (1) rerun the three queries; (2) write a query that finds the card testing, with the hint to count distinct cards by IP; (3) propose three alert rules, each with a threshold and an example of a false alarm; (4) write half a page for Mai whose first sentence is the conclusion.

> [!TIP] Keep logs properly
> Use one time zone, copy logs to a place the server administrator cannot erase, and never record mistyped passwords: they look very much like the right ones.

> [!WARNING] A common mistake
> Concluding "the attacker is in country X" from an IP address. An IP shows only the last hop, maybe another victim's machine. Write "from the IP range…", not a country or a person.

> Source: the course's simulated data; results run in DuckDB on 27/12/2026.`,"1s3tiqotpdr":`> Lesson question: **3 a.m., a stranger writes: "We have 48,000 rows of your customer data." Who decides, and what comes first?**

After this lesson, you can run an incident drill, build a timeline, identify the duty to notify and draft a message to customers *(CLO2, CLO3, CLO4, CLO5)*.

## 1. Six response steps

1. **Prepare:** a printed contact list, tested backups, clear authority to decide.
2. **Identify:** confirm whether it is real, how serious it is, and note the time of discovery.
3. **Contain:** cut infected machines off the network, lock accounts, change keys. **Do not power off, do not delete logs.**
4. **Eradicate:** remove malware, patch the flaw, look for back doors.
5. **Recover:** restore from a clean backup and watch closely for two weeks.
6. **Learn:** meet within 7 days, look for causes in the process, not for someone to blame.

A real case: on 24/3/2024 the securities firm VNDirect was hit by ransomware; only on 1/4/2024 did the exchanges let it reconnect. A week of downtime shows that recovery decides the loss more than the break-in does.

## 2. The tabletop scenario

This drill is paper, pen and talk only; nobody touches a real system. Groups of 5 to 6 take the roles of Mai (decides), Khoi (technical), Yen (customers), the accountant, a legal lead and a **scribe** who notes the time and every decision. The facilitator reads each stage; the group has 10 minutes per stage.

| Stage | What happens | The group must answer |
| :--- | :--- | :--- |
| 1, Wednesday 02:55 | Alert: 98% failed logins in one hour | Wake Khoi? What in the first 15 minutes? |
| 2, Wednesday 09:00 | 24 accounts opened, 15 strange orders being packed | Which orders to hold? Which of the 24 customers to tell? |
| 3, Wednesday 15:00 | A message demands VND 200 million with 50 genuine customer rows | Pay or not? Where did the data leave? When does the 72-hour clock start? |
| 4, Thursday 08:00 | A customer posts online, 2,000 shares | Who speaks, saying what, how soon? |

## 3. Legal duties

- **Personal Data Protection Law 91/2025/QH15, Article 23:** a violation that may harm data subjects must be reported to the authority within **72 hours** of discovery.
- **Law on Cybersecurity 116/2025/QH15**, in force since 1/7/2026: system owners must protect systems by level and cooperate in handling incidents.
- **Decree 330/2026/ND-CP** (19/8/2026) sets fines on personal data; illegal trading of data is fined as a multiple of the income.
- **E-commerce Law 122/2025/QH15**, in force since 1/7/2026: marketplaces must verify sellers and keep contract data; Little Lotus sells on two marketplaces, so it should tell them if its seller accounts are affected.

> [!EXAMPLE] Example 5: Working out the deadline
> **Data:** the customer data leak is discovered at 15:00 on Wednesday.
>
> **Sum:** 72 hours is 3 days, so the deadline is 15:00 on **Saturday**, not Monday. Do not count on weekends being excluded; go by the clock.
>
> **Conclusion:** send a first notice with what is known and add to it later. Waiting for complete information is the most common way to miss it.

> [!EXAMPLE] Example 6: A message to the 24 customers
> **Do:** "This morning someone logged in to your Little Lotus account with a password leaked elsewhere. We have locked the account and held the unusual order. They may have seen your name, address and phone number; we do not store card numbers. Please change this password wherever else you use it. For help, call the number printed on your parcel."
>
> **Do not:** "Our system had a small problem, thank you for your understanding."
>
> **Conclusion:** say four things: what happened, which data, what we have done, what you should do. Include no link, because criminals will copy the message at once.

> [!TIP] The timeline is an asset
> The scribe notes "time, action, who decided, on what basis". You will need it for the authority, the insurer and the review.

> [!WARNING] A common mistake
> Negotiating or paying in panic. First tell the authorities and your legal lead, and check that the sample really is yours, because many blackmailers bluff with old data.

> Source: [Nha Dau Tu on VNDirect](https://nhadautu.vn/hose-va-hnx-cho-phep-vndirect-ket-noi-tro-lai-d84792.html); [Rajah & Tann on the Cybersecurity Law](https://www.rajahtannasia.com/viewpoints/law-on-cybersecurity-comes-into-operation-on-1-july-2026-establishing-a-unified-legal-framework-on-cybersecurity-and-network-information-security-in-vietnam/); [EY on Decree 330/2026](https://www.ey.com/content/dam/ey-unified-site/ey-com/vi-vn/technical/tax/documents/ey-vn-decree-330-providing-sanctions-for-personal-data-protection.pdf); [Doanh Nghiep Hoi Nhap on the E-commerce Law](https://doanhnghiephoinhap.vn/chinh-thuc-bat-buoc-san-thuong-mai-dien-tu-dinh-danh-nguoi-ban-den-bu-neu-lot-hang-gia-141777.html). This lesson is for study, not legal advice.`,"1nche1su66i":`> Lesson question: **if you could do only three things in the next 30 days, what would you choose for the shop?**

After this lesson, you can build a risk-based 90-day security plan, defend it with numbers and commit to a code of ethics *(CLO2, CLO3, CLO4, CLO5)*.

## 1. From risk to plan

Do not start with a list of tools. Start with four questions: which **assets** do we hold, **who** wants them, which **way** is easiest, and **how much** would a loss cost? Lesson 1.5 gave Little Lotus two large risks: account takeover at VND 104 million a year and ransomware at VND 90 million a year.

> [!EXAMPLE] Example 7: Choosing by money saved
> **Four options** (cost a year, loss avoided, VND million):
>
> (1) Alerts by IP and passkeys: 30, avoids 78.
>
> (2) Offline backups, restore test each quarter: 25, avoids 72.
>
> (3) Training and drills: 6, avoids 15.
>
> (4) A 24-hour monitoring center: 180, avoids 40.
>
> **Sum:** net benefits are 48, 47, 9 and -140. The budget of 60 covers (1) and (2), using 55; option (3) needs VND 1 million more.
>
> **Conclusion:** asking for VND 1 million more to gain 9 is an easy yes. Option (4) sounds the most impressive and loses money.

## 2. The 90-day plan

| Phase | Work | Proof it is done |
| :--- | :--- | :--- |
| Days 1 to 30 | Passkeys for 5 administrator accounts; offline backup; close leavers' accounts | One successful restore, with the time taken |
| Days 31 to 60 | Two alert rules from Lesson 8.2; 3-D Secure for orders above VND 2 million; review payment page scripts | A test alert rings within 5 minutes |
| Days 61 to 90 | The drill of Lesson 8.3; e-contracts with time stamps; personal data policy | The drill timeline and three things to fix |

Measure the plan with four numbers each month: time to detect, time to recover, phishing report rate, and chargebacks as a share of card sales.

> [!EXAMPLE] Example 8: The chargeback rate
> **Data:** payments.csv has 1,703 approved payments worth VND 724,451,000 and 32 chargebacks worth VND 28,744,000.
>
> **Sum:** by count: 32 / 1,703 = 1.88%; by value: 28,744 / 724,451 = 3.97%.
>
> **Conclusion:** the two numbers tell two stories: criminals pick large orders. Report both, and say these are three days with attacks, not a normal level.

## 3. Professional ethics

1. **Test a system only with written permission** that states scope and time. Curiosity is not a legal reason.
2. **Report a flaw privately** to the owner, give time to fix it, do not post it and do not demand money.
3. **See as little as possible:** to prove data are exposed, look at one row; do not download the table.
4. **Say exactly what you know:** separate what was checked, what is guessed and what is unknown.

## 4. The group essay

Assignment 3 asks for a security plan for an online shop. A suggested structure:

1. Half-page summary: three actions, cost, benefit.
2. The shop and a data map: which data, where, who touches them.
3. A risk table in money (Lesson 1.5).
4. Technical measures explained with Chapters 2 to 7.
5. A response scenario and legal duties.
6. The 90-day plan, measures and the limits of your work.

> [!TIP] Write for the person who pays
> Read the summary to someone outside the field. If they ask "so what should I do?", it is not finished.

> [!WARNING] A common mistake
> Putting the real configuration, server addresses or unpatched flaws of a real shop in your essay. Ask permission, change names and remove details that could help an attacker.

> Source: drawn from earlier chapters; costs and reductions are assumed. The lesson video covers personal data protection.

## Exercises and self-check

1. A log shows one IP trying 55 accounts with 3 failures. Should it be blocked? Why?
2. A leak is discovered at 22:00 on Friday. When is the final deadline to notify?
3. A measure costs VND 40 million a year and cuts the chance of a VND 500 million incident from 20% to 5%. Is it worth it?

> [!NOTE] Answers
> Question 1: no; the failure rate 3 / 55 = 5.5% is normal, perhaps an office or a coffee shop sharing a line. Question 2: 22:00 on Monday, a full 72 hours including the weekend. Question 3: it avoids 500 × 15% = VND 75 million, minus 40 leaves a gain of VND 35 million, so yes.`,"2a823t5i03r":"Computes the hash of a file","20m40gmsbdu":"The file or signature changed, or the public key is wrong",qx9y54krvm:xn,"2b9l17f5sv0":"Card testing","221s3gnb0hf":"Many cards, small amounts, many declines, few IPs",fokfbd8ucp:Cn,"1no7bcbttzi":"Cut the network, lock accounts, keep the evidence","165jx3zwxdl":"72 hours","20i5mmmholu":"Deadline to report a personal data violation after discovery","2dfmpkq1j7x":"Tabletop drill",zd7517i6zm:En,flibmswh47:Ln,"25xxup8wovq":"Loss avoided minus the cost of the measure","1fptsdblt9u":"Responsible disclosure","11fzasj6ycc":"Reporting a flaw privately and waiting for the fix","7dx4uckwyd":'Verification reports "Verification failure". Which conclusion is right?',"7dv2addwul":"The private key has leaked","2p6r62zjn5":"The file, signature and public key do not match",qj2a210zg7:qn,"199lk4m5fz3":"The file is not encrypted","1b52gtgh7eo":"The file may have changed or you used the wrong key; check each possibility.","1xf98j0jsja":"When may you test another person's website for flaws?","1pyzr9fszzc":"With written permission that states the scope","16hgj2y5gik":"When the site has no password",qdufvj6pc2:Dn,"1z0k9wy78y8":"When done at night","9dwo4j6rs7":"Without permission even good intentions may break the law.","2263yfgtsqm":"An attack tries 1,900 accounts, once each. Which rule detects it?","2cx1upnrusf":"Lock an account after 5 failures","26q917zsoob":"Force a yearly password change",yaxxz2bz3:Pn,voquxvvyxz:In,"29luyqr1pz2":"Each account fails only once, so you must count by source.",slatasbinu:Mn,vqk3z2yxv6:Wn,"1x48qfp3ek2":"Reinstall at once",emxt4bu2hy:Nn,maiti1tc7z:On,"23ryi2elzgj":"Plugging in the backup may lose it too; deleting or reinstalling destroys the traces.","20qwvke09vi":"Which message to customers after a leak is most suitable?","1a9twh82d82":'"Routine maintenance."',axafbdnakz:Rn,"1xjlezt2w4p":'"We are completely safe."',"23xc3nzvjeg":"Stay silent and wait","54u1hp50l2":"Customers need these four points to protect themselves.","7lgzuvu63i":"One IP tries 60 cards, 54 are declined, VND 12 thousand each. What is the decline rate and what does it suggest?","13617p56slb":"54%, customers forgot their PIN",yl52grjfb8:jn,f20yhacmi4:zn,"1ujktsa7x0m":"90%, the gateway is broken","3cg6w7uajm":"54 / 60 = 90%; many different cards, small amounts, one source.",k38hr7xvfd:Vn,woa7rkkw9:Hn,"1dc1evkl0h6":"09:00 on 15/1","43gw2n1ae0":"17:00 on 16/1","27ij5fl09a3":"09:00 on 21/1",i1jv3jdbqq:Gn,"1f0r9ltssil":"A group has VND 50 million. Measure A costs 30 and avoids 70; B costs 25, avoids 60; C costs 20, avoids 52. Which two fit the budget with the largest net benefit?","1icgd8xykb7":"A and B","18cd1io3o8b":"B and C",ep49rark:Bn,krfeqg5esi:Fn,"9z38oves14":"A and C cost 50, net 40 + 32 = 72; B and C net 35 + 32 = 67; A and B cost 55, over budget.",z7z7q2egxd:Xn,ok6azze33d:Kn,t56rkxuq83:Yn,"165o6nbvmsi":"Content of the parts (CLO1, CLO2, CLO4)",ns1lejhi2a:Un,"137068wpkb3":"Argument (CLO1, CLO2)",s71ugiz6rt:Qn,"1ssc3hwppn1":"Conclusion and road map (CLO4, CLO5)","1ci9d1pc0ew":"Three phases with owners and measures, personal data duties met, one ethics commitment from each member.",b0nyyy80ns:_n,"129yikcwf1r":"Few errors, at least six sources in APA 7, AI help stated and contributions listed.","2a4z6ixqapi":"What are the three basic goals of information security?","1n41j329kui":"Fast, cheap, attractive","1km4siytb51":"Confidentiality, integrity, availability",p702yvttfj:$n,"1ndib4mmaz6":"Encryption, compression, storage","334j9b6z41":"Passwords and backups are measures; the three goals are what they serve.",uvecdd0hb3:Jn,"9nu56c44ju":"RSA is public-key, SHA-256 is a hash, ECDSA is a digital signature.","29upe5dpqfj":"To send Mai a secret message with RSA, which key encrypts it?","1w0rmat9q93":"The sender's private key","1unbvib0tvx":"The sender's public key","1xljycmv593":"Only Mai's private key opens it, and only Mai holds that key.","1kylob6yb7d":"Which tool filters the content of requests to a website to block attacks?",n6fot9lnxt:Zn,yw01s20p8l:et,"2bs1i487cyu":"Within 30 days",tnnxkr2k06:nt,"1w0xv6q2f1d":"Within 7 days","1pqxjdwcz3h":"No report is needed","21enbl6ygfj":"This is the time limit in Article 23 of the law.","22i0pe5e62k":"How does ransomware mainly do harm?","1b7kqfal34r":"It dims the screen",mrriuqf6oi:tt,pn0714um2w:st,"1ceve1ctjll":"It raises the power bill",tm0s1qfi8t:at,"1d8gkpk5ij2":"Why not store passwords with plain SHA-256?",dsuhch6gj5:ot,"1u1br57yole":"Because it can be decrypted","68n00blu99":"Because the value is too long","21cyrckeri7":"Because it has been broken",sh2hizfo22:it,bqhnt0mnkj:rt,gkliwqrl6r:ht,"1pgvn8wcods":"An HMAC uses a public key","1vc03az9te2":"An HMAC hides the content","2deajhcecg0":"Both sides share one key, so it gives no non-repudiation","17v56788deh":"The receiver could have made the same HMAC, so it does not prove who sent it.","3yaac495z0":'Staff receive an email saying "your store will be closed" with a login link. What is right?',"1dm5s12hxi5":"Click the link to make sure","26vle5nriv3":"Open the marketplace from a saved address and tell the technical team","27i6lg6qyna":"Reply to ask for more time","1wx2kjs3ktd":"Forward it for everyone to try",k84s0ssyn0:ct,ciun6tbpu6:lt,kingdj9fi8:dt,kq68d13gv3:ut,"2fxw3wft3ac":"Make customers change passwords","1ui51tqv4br":"The server checks who owns the order on every request","4oo21jalby":"This is broken access control, first in the OWASP 2025 list.","1r4dsxh7ya4":`Verifying a file's signature says "Verified OK". What is still uncertain?`,"1shzgbfasjm":"Whether the file changed after signing",hkhycxquue:mt,nmqx3qxbin:pt,eum4r7sbab:yt,"1pknvuh99wd":"A certificate or another channel must confirm who owns the key.","1mx642wm6t":"You happen to find a company's backup folder open to the public. What is professionally ethical?",nxnt1nvhbk:gt,"1rvfgbhxur6":"Download it all as proof","16nu3c6tdpi":"Post it online to warn everyone",r3ccqccvqr:ft,qygkz8n07t:wt,"15qegd02iuv":"In an incident drill, why is a scribe needed to note the time and every decision?",u44sia2hwm:bt,"18cn1gg7yp9":"To have a timeline for reports and learning","1wpo5g7k503":"To make the meeting longer",en3hyu7wqu:kt,"1ql3rgjwabw":"Under stress nobody remembers times, and the 72 hours run from discovery.","1dyztjfr7a9":"Why should a new system not start with DSA signatures?","2dp54gi1sw9":"Because DSA has no private key","2bhmetzqqvr":"Because DSA hides the content","2g2knk1ffps":"Because FIPS 186-5 allows DSA only for verifying old signatures","231zou03znn":"Because DSA needs its own server","1bo3uee4q96":"Choose ECDSA, EdDSA or RSA for new signatures.","136ri7y344x":"The affine cipher y = 3x + 5 (mod 26), with A = 0. Which letter does H (7) become?",svghy3ejok:vt,"1nvjaxw4syg":"RSA with p = 3, q = 11, e = 3. What is the private key d?","120xxgfwr7c":"An incident costs VND 300 million with a 10% chance a year. Measure A costs VND 12 million and cuts the chance to 2%. What is the net benefit a year?",lbncbs3hk3:At,"2ee74e12e74":"VND 12 million","1jzqa2aged8":"VND 24 million","1d5469q247v":"VND 18 million","15lwznpbodq":'A log has three IPs: IP 1 tries 80 accounts, 3% fail; IP 2 tries 45, 97% fail; IP 3 tries 1, 100% fail. Under the rule "10 or more accounts and over 80% failures", which is blocked?',tqixgt372f:St,"13czzcqgtqs":"IP 2 and IP 3","27858yt1tl1":"IP 2 only","1i3pio7071":"All three",epkht7pb8m:Tt,"133u6bj6ml8":"A group has 4 people with 6 hours each. Tasks: log analysis 9 hours, report 8, slides 5, and a 1-hour drill for everyone. How many hours are left?","230y0w7vn5d":"2 hours short","1dvc0jylucw":"2 hours left",tdw6gegjrb:xt,"22lddia2ova":"Exactly enough","2bg1p4h88hq":"Available 4 × 6 = 24 hours; needed 9 + 8 + 5 + 4 × 1 = 26. Cut work or add time from the start.",vf8jsygjs7:Ct,"2ed44ea7vgl":"The contract lost its value on 30/6/2026","20pnx9v7nx7":"It must be signed again every year","1ijzbgojhhx":"The time stamp replaces the signature","1xq05jkgywz":"It can be proved that it was signed while the certificate was valid","27gv3tatdx5":"12/6/2026 is within the validity period, and the time stamp proves that date.",g4efrsvod6:Et,"1firz8yfncg":"Welcome to E-Commerce Safety and Security (076774)!","1ofdmyo4v91":"The course has 8 chapters over 10 weeks, follows syllabus 076774 and adds the protection of payment, login and websites along with four practice lessons. Read the study guide, open the data page, then go to Chapter 1 to meet Little Lotus. Every tool in the course is free. Practice only on your own machine and data. You can ask questions in the Q&A section of each lesson."};export{A as adoa7oj33q,Ce as al4f57qavn,Ze as amcofgb8yv,P as ax7pzkd6yz,Rn as axafbdnakz,_n as b0nyyy80ns,rt as bqhnt0mnkj,ze as c3ulwjvlmn,W as c7spizf0pg,h as cboselg4cd,Ae as cdxfklvy7w,lt as ciun6tbpu6,Fe as d43kyp3e5w,V as d4s2mu43os,ce as d58notecbd,qt as default,ln as dgys87nix,m as dh3dn0e2la,ot as dsuhch6gj5,je as e288h1e0or,Re as ect1ocru53,q as eglgzffl7b,Nn as emxt4bu2hy,kt as en3hyu7wqu,mn as ent66e12oa,qe as enyfzubjn5,Bn as ep49rark,ge as ep7yfy2lkv,Tt as epkht7pb8m,vn as er0j17mx8u,D as er9rewb69s,yt as eum4r7sbab,zn as f20yhacmi4,g as fkxb3oq7bn,Ln as flibmswh47,v as fmlpkypy7c,Cn as fokfbd8ucp,i as fomuxv5n5r,X as fr3ttybkyo,C as fsk5t5bq7s,E as fyrlpmy4e1,gn as fzxx1cjl1h,J as g2x1t9ajta,Et as g4efrsvod6,Sn as gapp9wdkok,ke as ghi4cc4e8h,_ as giq9gl0ijt,ht as gkliwqrl6r,sn as glvngjoce0,ie as gqby7sn8a6,yn as gybnbavsvp,Ve as h6m0re8id8,Je as h7rq5vfl9t,mt as hkhycxquue,cn as hs79iccaek,fe as huva22rrma,Gn as i1jv3jdbqq,Le as i4snebijhr,d as ihmheq8m4t,L as ik9limn4lc,T as ioubswk3dd,Se as j1oao1az0m,U as jgvd7vbied,f as jo9qwyqfs0,Ge as jopw5x1ec6,Q as jqi6u3h1lh,Vn as k38hr7xvfd,b as k6m47j5h1i,ct as k84s0ssyn0,l as kcyh94ipxz,p as kdls4mrn97,N as kenj6how7c,dt as kingdj9fi8,ut as kq68d13gv3,Fn as krfeqg5esi,Qe as kvo1pur3uf,Xe as kyyx8mve90,en as l4eu0wbnis,Oe as l8a4piotma,At as lbncbs3hk3,S as lfr3lk4ssj,B as limoxr48um,pe as lvcn05s1y8,c as lyepqoogc2,On as maiti1tc7z,pn as mfbt2acenh,Ke as mj3lo1mgnt,tt as mrriuqf6oi,e as mtdnid2u25,hn as n4dqhxrrfv,Zn as n6fot9lnxt,He as n7qq6i0z1b,tn as ndfun606o0,bn as neigunivbp,me as nfvn1yuqlo,pt as nmqx3qxbin,ae as nnwrkufvg4,Un as ns1lejhi2a,gt as nxnt1nvhbk,Ye as o0sncv7crq,re as o5h1lhqy4h,z as o8zrmjqq9k,k as o9q4tt99aa,_e as o9s4agqaea,se as obs1giho1m,Kn as ok6azze33d,I as oplz8hq7z4,Ue as oriz072kc0,s as p6qqvwoomx,$n as p702yvttfj,de as p90296cfa3,st as pn0714um2w,Ee as q0v8cxsesu,Dn as qdufvj6pc2,qn as qj2a210zg7,rn as qu66d372mx,xn as qx9y54krvm,wt as qygkz8n07t,Y as r0dhoieinf,ft as r3ccqccvqr,Be as r4faq3n1hd,kn as r4x4xguhit,G as r6do93bexu,be as ra76bahj29,n as rbbdpe502q,u as rkpz4i740x,te as rm7co9xjya,nn as rq09c0uvks,w as rvxxckvq6s,y as s4c5bxc5m2,Qn as s71ugiz6rt,K as scq2efoa76,it as sh2hizfo22,we as skjnoksb5o,Mn as slatasbinu,vt as svghy3ejok,Yn as t56rkxuq83,un as t86gm09iu8,xt as tdw6gegjrb,at as tm0s1qfi8t,nt as tnnxkr2k06,F as to6gh35j6t,St as tqixgt372f,Pe as u2e2ir2vfw,bt as u44sia2hwm,fn as u4uc2gl535,H as ueasbpxp2j,O as ulr87iopb,An as urpmaf5end,Jn as uvecdd0hb3,j as uxxoiyps26,De as v0tyxfj3h6,on as v7ajxspemm,Lt as v856p9acr8,Ct as vf8jsygjs7,a as vfue18lv26,Tn as vji03ouh1i,r as vn9vskpruj,In as voquxvvyxz,Wn as vqk3z2yxv6,$e as vs36ik245y,Ne as vy1v7px2qw,R as wfz6yznwh3,Z as wh2o4q51oa,Hn as woa7rkkw9,ye as wodh22gjl9,an as wto45105n9,dn as wz1tdhe3ns,oe as x5krc4r3lp,t as x7xarcfnew,Te as xbl21y15rl,We as xdflp7bdxh,ve as xipf3o0y6w,$ as xnjapjz9wn,le as y0z6cl6hx3,xe as y42si8uuvs,o as y50r8t31ds,ee as y5ifo32hyw,he as y6bylkrha1,Pn as yaxxz2bz3,ue as ygjqo1g2qt,x as ykju0wok36,jn as yl52grjfb8,Ie as yq4j3i5syt,et as yw01s20p8l,Xn as z7z7q2egxd,En as zd7517i6zm,Me as zr8mf1m8ub,ne as zskrlup69c,M as zyaxrm1bpc,wn as zziq16skl};
