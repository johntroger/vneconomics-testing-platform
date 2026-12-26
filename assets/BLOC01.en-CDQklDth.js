const e="MIT's course [Blockchain and Money](https://ocw.mit.edu/courses/15-s12-blockchain-and-money-fall-2018/) is licensed CC BY-NC-SA 4.0. It was filmed in 2018, so its figures and law are dated, but its way of framing questions is still very good. Watch it alongside Chapters 2, 4 and 5.",n=`> Question for this lesson: **anyone can open their computer and edit their own copy of the ledger. So why can no one fool the whole network?**

After this lesson you can explain what a blockchain is made of and work out why changing an old transaction is hard *(CLO1)*.

## 1. What is a blockchain?

A **blockchain** is a transaction ledger kept by many computers together. Transactions are grouped into **blocks**. Each block contains the fingerprint of the previous block, so the blocks hook together into a chain.

Compare it with a bank's ledger:

| Criterion | Bank ledger | Public blockchain |
| :--- | :--- | :--- |
| Who keeps the ledger | The bank | Thousands of computers |
| Who may write | Authorised staff | The computer that wins its turn under shared rules |
| Fixing errors | The bank adjusts | Add a new transaction, never erase the old one |
| What you trust | The institution and the law | Software rules, cryptography and economic incentives |

Blockchain 1.0 is the stage where the technology is used for **money**. Blockchain 2.0 adds **contracts**. Blockchain 3.0 opens it to **fields beyond finance**. This division comes from Melanie Swan. It helps organise knowledge; these are not three software versions.

## 2. SHA-256: a fingerprint of data

A **hash function** turns data of any length into a string of fixed length. SHA-256 always outputs 256 bits, written as 64 characters. It has four properties:

- **Fixed:** the same input always gives the same result.
- **One-way:** you cannot work back from the result to the input.
- **Sensitive:** change one letter and the result changes completely.
- **Hard to collide:** in practice no one can find two inputs with the same result.

For example, the hash of \`Blockchain\` starts with \`625da44e\`. The hash of \`blockchain\` starts with \`ef7797e1\`. Only one capital letter differs.

Hashing is **not** encryption. Encrypted data can be decrypted with a key. Hashed data has no key that can undo it.

> [!EXAMPLE] Example 1: Mining a miniature block
> **Data:** \`An tra Binh 50\` (An pays Binh 50). **Rule:** add a number at the end so that the hash starts with four zeros.
> **Chance on each try:** each character has 16 possibilities, so it is 1 in 16 to the power of 4, or 1 in 65,536.
> **Result when the computer tries in order from 0:** the number 11239 works. The hash of \`An tra Binh 50|11239\` starts with \`0000128004a7\`.
> **Now change 50 to 500:** the hash becomes \`991844a243a6\`. The four zeros are gone, and anyone who checks sees it at once.
> **To hide the change,** the cheater must search for a new number for this block and for every block after it.
> **Observation:** finding the number takes thousands of tries, but checking it takes one.

## 3. What does an immutable ledger mean?

"Immutable" means **very expensive to change**, not "physically impossible to change". Suppose an attacker holds a share $q$ of the power and honest participants hold $p = 1 - q$. When the attacker is $z$ blocks behind, the chance of catching up is roughly:

$$P = \\left(\\frac{q}{p}\\right)^z \\quad (q < p)$$

> [!EXAMPLE] Example 2: Why wait a few more blocks?
> **Attacker holds 10%, 6 blocks behind:** 0.1 divided by 0.9, to the power of 6, is about 0.000002. That is two in a million.
> **Attacker holds 30%, 6 blocks behind:** 0.3 divided by 0.7, to the power of 6, is about 0.006. That is 0.6%.
> **Attacker holds more than 50%:** sooner or later they catch up. This is a **51% attack**.
> **Lesson:** small orders can wait for few blocks, large transactions should wait longer. Small networks are easier to attack than large ones.

A ledger that is hard to change does **not** mean the data in it is right. If someone enters it wrongly at the start, the blockchain will keep that error very carefully.

## 4. Distributed peer-to-peer networks

In a **P2P network**, each computer (called a **node**) connects to some others and passes on new messages. There is no central server to switch off. When a node receives a block, it **checks for itself** against the rules: is the signature right, is the balance sufficient, does the hash qualify? A wrong block is rejected, whoever sent it.

The right to spend comes from a **private key**. The private key creates digital signatures, while the public key and address let others check them. Lose the private key and you lose the right to spend. Whoever has the private key can spend.

Now for the opening question. You can edit your own copy, but other nodes check for themselves and reject it. To win, you must redo the work faster than all the rest of the network.`,t=`> Question for this lesson: **a meme coin has a market cap of 100 billion VND. Can someone holding 1% sell it for 1 billion?**

After this lesson you can classify crypto assets, read market figures correctly and state the limits of blockchain *(CLO1, CLO2, CLO5)*.

## 1. The market picture

On 23/12/2026 the total market cap of crypto assets was about **1,730 billion USD**, of which Bitcoin made up **55%**. The figure changes by the hour. When you quote it, give the date and the source.

Source: [Au79 Macro citing CoinMarketCap](https://martyau79.substack.com/p/23dec2026-crypto-and-macro-liquidity).

A **coin** is the native currency of a blockchain, used to pay network fees. A **token** is created by a contract on an existing blockchain. "Cryptocurrency" is the familiar word, but many types do not behave like money.

## 2. Bitcoin: "digital gold"

Bitcoin has a cap of **21 million** coins. The block reward halves every 210,000 blocks, about four years. Since April 2024 the reward has been 3.125 BTC per block. In March 2026 the 20 millionth coin was mined.

> [!EXAMPLE] Example 1: How fast does the supply of Bitcoin grow?
> **Each day:** 144 blocks × 3.125 = 450 BTC.
> **Each year:** 450 × 365 = 164,250 BTC.
> **Compared with the existing 20 million:** about 0.82% a year.
> **After the next halving, expected in 2028:** about 0.4%.
> **Careful:** slow supply growth does not guarantee a rising price. Price also depends on demand, and demand can fall sharply.

The phrase "digital gold" stresses scarcity. Unlike gold, Bitcoin has existed only since 2009 and its price swings far more.

Source: [The Block, 3/2026](https://www.theblock.co/post/392660/bitcoin-mined-supply-hits-20-million-btc).

## 3. Ethereum and Cardano

**Ethereum** pioneered **smart contracts**: users send whole programs to the network, not just payment orders. You will study this closely in Chapter 2 and write your own in Chapter 6.

**Cardano** stands out for **decentralised governance**. Major changes go through votes by three groups: delegated representatives (DReps), stake pool operators (SPOs) and the Constitutional Committee. A proposal needs approval from at least two of the three groups. It is an experiment in how a community sets its own rules, and it has not been proven better than every other way.

Source: [Cardano Foundation](https://cardanofoundation.org/governance).

## 4. NFTs, stablecoins, CBDCs and memes

- **NFT (non-fungible token):** each token has its own ID, used for digital art, tickets and certificates. Buying an NFT means owning the **token**. Copyright in the work is yours only under a separate agreement.
- **Stablecoin:** a token designed to hold its price, usually against the USD. Some are backed by cash and bonds, some by crypto assets, some rely on algorithms. TerraUSD was of the last kind and collapsed in May 2022.
- **CBDC:** digital money issued by a central bank and a liability of the state. It does not have to use a blockchain.
- **Meme coin:** a token born from a joke or a trend, usually without cash flow or use. Its price rests on attention.

In late December 2026 the total supply of stablecoins was about 277 billion USD, with USDT alone at about 61%. On CBDCs, the Atlantic Council counts 146 countries and currency unions exploring them, but only **3 countries** have officially launched one.

Source: [DefiLlama](https://defillama.com/stablecoins), [Atlantic Council, updated 5/2026](https://www.atlanticcouncil.org/cbdctracker/).

> [!EXAMPLE] Example 2: Is a market cap of 100 billion really 100 billion?
> **The meme coin:** 1 billion tokens, last traded at 100 VND. Market cap: 100 billion VND.
> **The liquidity pool** for trading holds only 200 million VND and 2 million tokens.
> **The holder of 1%** sells 10 million tokens. The pool keeps the product of both sides constant: 200 × 2 = 400.
> **After the sale:** the pool has 12 million tokens, so it has 400 divided by 12 = 33.3 million VND left.
> **The seller receives:** 200 minus 33.3 is 166.7 million VND, not 1 billion.
> **New price:** 33.3 million divided by 12 million tokens, about 2.8 VND. Down 97%.

That answers the opening question. Market cap is the last price times the quantity. It is not the amount of money that can be taken out.

## 5. The limits of blockchain and cryptocurrency

- **Speed and fees:** public networks process more slowly than card systems, and fees rise when they are busy.
- **No undo button:** money sent by mistake or to a scammer is hard to recover.
- **Wrong data in, wrong data out:** a blockchain cannot verify the real world.
- **Privacy:** transactions are public forever, and an address may be traced to its owner.
- **Scams:** promises of fixed returns, pressure to pay in more, impersonation of celebrities.

> [!TIP] Vietnam perspective
> The 2026 Chainalysis crypto adoption index ranks Vietnam **18th** of 117 countries, and 7th on total flows. Many articles still quote the higher ranks of earlier years. The 2026 method uses four sub-indexes, so ranks from different years cannot be compared directly. Since 01/01/2026 the Law on Digital Technology Industry has recognised **digital assets** as property. That does not turn crypto assets into money for payments.
> Source: [Chainalysis 2026](https://www.chainalysis.com/blog/2026-global-crypto-adoption-index/), [Law 71/2025/QH15 (in Vietnamese)](https://thuvienphapluat.vn/van-ban/Cong-nghe-thong-tin/Luat-Cong-nghiep-cong-nghe-so-2025-so-71-2025-QH15-621341.aspx)

> [!WARNING] Common mistakes
> **Saying "hashing is encryption".** A hash has no key to undo it.
> **Saying "data on a blockchain is always right".** It is only hard to change after it is written.
> **Treating stablecoins and CBDCs as the same.** Stablecoins are issued by companies or protocols, CBDCs by central banks.
> **Treating market cap as money that has flowed in.** Look at liquidity as well.

This course explains mechanisms and risks. It does not advise you to buy or sell any asset.

## Practice and end-of-chapter check

1. A BFT network has 22 nodes. What is the largest number of cheating nodes it can tolerate?
2. A hash must start with three zeros. How many tries does it take on average?
3. A network rewards 5 coins per block, 1,000 blocks a day, and has 50 million coins in circulation. What is the yearly supply growth?

*Answers: (1) 21 divided by 3 is 7 nodes. (2) 16 to the power of 3 is 4,096 tries. (3) 5,000 × 365 = 1,825,000, divided by 50 million is 3.65%.*

---

### Open resources for further reading
- [Anders Brownworth, a blockchain demo in the browser](https://andersbrownworth.com/blockchain/).
- [NIST, Blockchain Technology Overview](https://csrc.nist.gov/pubs/ir/8202/final).
- [Mastering Bitcoin, open edition on GitHub](https://github.com/bitcoinbook/bitcoinbook).`,o="The four main properties of SHA-256?",a="Why does editing an old block break the later ones?",s="Each block contains the hash of the previous one. Edit a block and its hash changes, so every later link is wrong.",i="At least 3f + 1 nodes.",r="In a blockchain, each block is linked to the previous block by:",l="the hash of the previous block",h="the network provider's serial number",c="The hash of the previous block sits inside the next one. If the previous block is edited, the link breaks at once.",d="Why do we say hashing differs from encryption?",u="Hashing runs more slowly",m="Because one person can create thousands of fake computers",p="Every 720 days",y="The market cap is 100 billion VND, but that much money cannot be taken out",g="A holder of 10% can certainly sell for 10 billion VND",f="500 million × 200 = 100 billion VND. The money that can be taken out is limited by liquidity.",w='A friend says: "It is on the blockchain, so it must be genuine." The best reply is:',b=`> Question for this lesson: **an organisation lets every token holder vote. Why can five wallets decide almost everything?**

After this lesson you can assess how decentralised an organisation is and choose a sensible place to store data *(CLO1, CLO2, CLO4)*.

## 1. The ecosystem around a blockchain

A blockchain is good at keeping **small, important** data. Real applications need three more things:

- **Storage:** IPFS finds files by the hash of their content. Filecoin and Arweave pay people who keep files.
- **Communication:** protocols for messaging from wallet to wallet, without going through a company.
- **Computation:** networks that rent out machines, then send the result with proof to the blockchain.

> [!EXAMPLE] Example 1: Should you store photos on a blockchain?
> **Writing 32 new bytes** costs about 20,000 gas. Assume 4 gwei and 1 ETH at 2,000 USD.
> **A 1 MB photo** has 1,048,576 bytes, divided by 32 is 32,768 slots.
> **Total gas:** 32,768 × 20,000 = 655,360,000, far beyond the capacity of a block.
> **Cost:** 655,360,000 × 4 gwei = 2.62 ETH, about 5,243 USD.
> **Storing only a 32-byte hash:** 20,000 gas, about 0.16 USD.
> **The right way:** keep the photo off-chain and the hash on-chain. Anyone who downloads the photo can check whether it was changed.

IPFS does not keep files forever by itself. When no machine keeps a file any more, it disappears, while its hash stays there.

## 2. DAPP, DAO, DAC and DAS

Four concepts in order of increasing autonomy, following Melanie Swan's presentation:

| Concept | Meaning | Easy example |
| :--- | :--- | :--- |
| **DAPP** | Decentralised application with a smart contract at its core | A token swap site |
| **DAO** | Decentralised autonomous organisation, with its rules and treasury in contracts | A community that votes on spending its fund |
| **DAC** | Decentralised autonomous corporation, with a business goal and shared benefits | A ride-hailing service owned by its drivers |
| **DAS** | Decentralised autonomous society, many such organisations working together | An idea for the future, with no complete model yet |

A DAPP may be only half decentralised: the contract is on-chain, but a company holds the website. Ask: who can switch it off, who can upgrade the code, who holds the key to the treasury?

> [!EXAMPLE] Example 2: Five wallets beat a community
> **The DAO has** 1,000,000 tokens. Five large wallets hold 400,000, 80,000 each.
> **The rest:** 600,000 tokens, but only 10% vote, or 60,000.
> **Total votes:** 460,000. The five wallets have 400 out of 460, or 87%.
> **Try quadratic voting:** votes equal the square root of the tokens. Each large wallet has 283 votes, five wallets have 1,414.
> **600 small holders** with 100 tokens each get 10 votes each, 6,000 in total. The five wallets are down to 19%.
> **The loophole:** a large wallet can split into thousands of small ones. Quadratic voting needs proof that each person has only one identity.

That answers the opening question: one token one vote, plus indifference, creates concentrated power.

**The lesson of The DAO (2016).** This investment fund gathered millions of ETH and then lost about 3.6 million ETH through a bug in its code. The Ethereum community chose to rewrite history to return the money. The dissenting group kept the old chain, now Ethereum Classic. So "code is law" still stops before a human decision.

## 3. A path to artificial intelligence?

Swan imagined ever more autonomous contracts becoming a form of artificial intelligence. So far the two technologies have met in more practical places:

- **AI agents paying each other:** software with a wallet that buys data or services within a limit.
- **Tracing content:** recording a hash and a signature to show who made an image and when.
- **Markets for data and computing:** rewarding people who contribute data or graphics cards.

Blockchain does not make AI smarter, while AI can make contracts less predictable. Giving a wallet to software that decides for itself requires limits, a stop button and a responsible person.

> [!TIP] Vietnam perspective
> On 05/12/2026 **NDAChain**, the national blockchain platform of the National Data Center, was announced as operational together with the National Data Exchange. NDAChain supports identity, authentication, traceability and **smart contracts**. According to press reports in 2025, it is a **permissioned** network, meaning its validator nodes are run by selected organisations. It differs from an open network such as Ethereum and serves a different purpose.
> Source: [Ha Tinh portal, citing the Government newspaper (in Vietnamese)](https://hatinh.gov.vn/vi/bai-viet/thu-tuong-du-le-cong-bo-van-hanh-san-du-lieu-quoc-gia-nen-tang-chuoi-khoi-quoc-gia), [VietnamPlus (in Vietnamese)](https://www.vietnamplus.vn/nen-tang-blockchain-quoc-gia-ha-tang-moi-cua-chu-quyen-so-viet-nam-post1047045.vnp)

> [!WARNING] Common mistakes
> **Saying "a wallet contains coins".** A wallet holds the private key. The balance is on the blockchain.
> **Calculating gas as a percentage of the amount.** Gas depends on the number of computations.
> **Assuming a DAO is always democratic.** Look at who holds the tokens and how many people vote.
> **Forgetting the oracle.** A contract does not know about real-world events by itself.

## Practice and end-of-chapter check

1. Someone locks 5 ETH at 2,400 USD and borrows 6,000 USD. The liquidation threshold is 75%. At what price are they liquidated?
2. A transaction uses 100,000 gas, base fee 8 gwei, priority 2 gwei. What is the fee in ETH?
3. Name one kind of data that should be on-chain and one that should be off-chain in a ticketing application.

*Answers: (1) 5 × price × 75% = 6,000, so the price is 1,600 USD. (2) 100,000 × 10 = 1,000,000 gwei, or 0.001 ETH. (3) On-chain: who owns the ticket. Off-chain: event photos, customers' names and phone numbers.*

---

### Open resources for further reading
- [ethereum.org, the Ethereum Virtual Machine](https://ethereum.org/en/developers/docs/evm/) and [Gas and fees](https://ethereum.org/en/developers/docs/gas/).
- [ethereum.org, Oracles](https://ethereum.org/en/developers/docs/oracles/) and [DAOs](https://ethereum.org/en/dao/).
- [MIT OpenCourseWare, the course Blockchain and Money](https://ocw.mit.edu/courses/15-s12-blockchain-and-money-fall-2018/).`,k="What is a smart contract?",v="A program stored on a blockchain that runs when called and when its written conditions are met.",T="The contract does not know the borrower and cannot chase a debt. It relies only on the locked assets.",A="What does a crypto wallet actually hold?",D="How does a DAO differ from a DAC?",x="The language is powerful enough to write any algorithm. Ethereum uses gas to stop programs from running forever.",C="The miner",S="A contract cannot read outside data by itself. The oracle does that.",E="Why does Ethereum need gas?",I="To keep the price of ETH stable",j="The organisation is very decentralised because it uses a blockchain",q="Three wallets hold 75% of the votes, so in effect they decide the result",L="The result is void because it is below 50%",W="keep the images only on the group leader's phone",O="write the admin password to the blockchain",N="keep images in off-chain storage and write their hashes to the blockchain",z="Smart contracts are never wrong",P="A blockchain automatically refunds money after an attack",V="the issuer",B="Proof of existence speaks only about the file and the time. Authorship needs other evidence.",H="Because the hash is too long",M="Because the possibilities are limited, so it can be found by trial hashing",U="Because hash functions work only on letters",R="A learning fund pays 200 thousand at milestone 1 and 300 thousand at milestone 2. 70 people pass milestone 1 and 40 pass milestone 2. The cost per person who finishes is:",F="650 thousand VND",X="26 thousand VND",G="Total spending is 70 × 200 + 40 × 300 = 26,000 thousand VND. Divided by 40 people it is 650 thousand VND.",Q="Which case suits blockchain best?",$="A family's expense book",Y="A shop's customer list",_="Shipping lines, ports and customs of several countries writing the same documents",K="A project costs 1,200 million VND over 5 years and brings each member 200 million a year. At least how many members must share the cost equally for each to profit?",Z="The 5-year benefit is 1,000 million. One member loses 200 million. With two members each pays 600 million and gains 400 million.",J="stay silent because it is a technical matter",ee="How does a wholesale CBDC differ from a retail one?",ne="Money and assets change hands at the same time, or nothing happens.",te="Compare the assets it holds with what it owes customers, not just the assets.",oe="A network that lets only approved members read and write is called:",ae="a public network",se="a test network",ie="a wireless network",re="Four companies, each pair spends 100 million VND a year on reconciliation. A shared ledger costs a base fee of 200 million plus 80 million per company. The correct conclusion is:",le="Both ways cost the same",he="The shared ledger is 200 million cheaper",ce="Why do many countries limit how much retail CBDC each person may hold?",de="So that deposits do not leave commercial banks too quickly",ue="So that people use more cash",me="On a centralised exchange, who usually holds the private keys to the assets?",pe="The exchange holds the assets for you. If it fails, users become creditors.",ye="146 million VND",ge="30 million VND",fe="Computers cannot be used",we="A DAO wants to stop people borrowing tokens for one day to drain the treasury. The most sensible measure is to:",be="hide the treasury address",ke=`> **AI use level: AI-1 (AI-assisted).** You may use AI for suggestions, style editing and finding errors. The content and reasoning must be your own. At the end of your submission, state which tool you used, what you used it for, and what you verified and changed.

## Requirements

A group of 3 to 5 people chooses **one real problem** in payments, supply chains, education, health or public administration. Answer the question: **should blockchain be used?** *(CLO1, CLO2, CLO3, CLO5)*.

**The presentation lasts 10 to 12 minutes and has five parts:**

1. **The problem:** who is losing money or time, how much, and from which source.
2. **The six questions** in Lesson 3.3, each answered with a reason.
3. **Three options:** do nothing, an ordinary database, a blockchain. Compare costs and benefits over 5 years and state the assumptions.
4. **Risk and policy:** personal data, law, who must agree to take part.
5. **Conclusion:** choose one option and say what evidence would change the group's mind.

The conclusion "blockchain should not be used" still earns full marks if the reasoning is solid.

**Before submitting, check for yourselves:** does every figure have a source or a calculation, do the slides contain personal data, does any sentence advise buying or selling assets?

**How to submit:** paste the links to the slides and the presentation video (viewing allowed), with a summary of 200 words.`,ve="Form of the presentation",Te="Uses presentation tools and suitable visuals, and exposes no personal data.",Ae="Keeps to the time allowed.",De=`> Question for this lesson: **two projects both have a token price of 0.10 USD. Why might one of them fall sharply in month 13?**

After this lesson you can recognise crypto assets under international standards and read a token unlock schedule *(CLO1, CLO2, CLO3)*.

## 1. Accounting for cryptocurrency

If a company holds crypto assets, what does it record them as? In 2019 the IFRS Interpretations Committee concluded that crypto assets are **not cash** and **not financial assets**.

- **Held for sale in the ordinary course of business:** inventory under **IAS 2**.
- **All other cases:** intangible assets under **IAS 38**.

This conclusion covers crypto assets that no one issued and that carry no claim on anyone, such as Bitcoin. Stablecoins with a right to be redeemed for money must be analysed separately.

> [!EXAMPLE] Example 1: Three years of holding a crypto asset under the cost model
> **Start of year 1:** a company buys for 500 million VND to hold long term, recorded as an intangible asset.
> **End of year 1:** the recoverable amount is 350 million. Record an impairment loss of 150 million in profit or loss.
> **End of year 2:** the value rises to 600 million. The reversal is limited to the original cost, a gain of 150 million. The books show 500 million.
> **The 100 million above cost:** not recorded, only disclosed in the notes.
> **In year 3 it sells for 600 million:** a gain of 100 million is recorded at the sale.
> **Observation:** the books record losses quickly and gains slowly.

From the 2025 financial year, US standards measure many crypto assets at **fair value**: rises and falls both go to profit or loss. The same asset gives two results under two sets of standards. When you read a report, check which standard the company uses. In Vietnam, ask an auditor before recording.

Source: [IFRS Interpretations Committee, 6/2019](https://www.ifrs.org/content/dam/ifrs/supporting-implementation/agenda-decisions/2019/holdings-of-cryptocurrencies-june-2019.pdf).

## 2. Tokens are not shares

| Criterion | Share | Utility token | Governance token |
| :--- | :--- | :--- | :--- |
| What you have | Part of a company | The right to use a service | The right to vote in a protocol |
| Profit | May receive dividends | None | Usually none |
| On liquidation | A share of what is left | Usually nothing | Usually nothing |
| Protected by | Company and securities law | Terms of service | Code and community |

One company may have both shareholders and token holders. When their interests differ, directors usually owe legal duties to shareholders. Token buyers should know this in advance.

The name does not decide the nature. If buyers put in money and expect profit from the work of others, many countries treat it as a **security**, even if the project calls it a "utility token".

## 3. Tokenomics

**Tokenomics** is the economic design of a token: how many are created, who gets them, when they unlock and what they are for. Four questions to ask:

1. Is there a cap on **total supply**? Who may issue more?
2. What percentage does the **allocation** give to the team, investors and community?
3. What is the **unlock schedule**? The **cliff** is the period of full lock-up, and **vesting** is gradual release.
4. What is the **reason to hold** the token, apart from hoping the price rises?

> [!EXAMPLE] Example 2: Month 13 of project X
> **Total supply:** 100 million tokens. **In circulation at launch:** 15 million. **Price:** 0.10 USD.
> **Circulating market cap:** 15 million × 0.10 = 1.5 million USD.
> **Fully diluted valuation (FDV):** 100 million × 0.10 = 10 million USD, 6.7 times as much.
> **The team holds 24 million tokens:** locked for 12 months, then released evenly over 24 months, or 1 million a month.
> **From month 13:** if other sources stay the same, supply grows by 1 in 15 each month, about 6.7%.
> **If demand does not grow,** the price is under pressure. If the market cap stays at 1.5 million, the price after one month is 1.5 divided by 16, about 0.094 USD.

That answers the opening question. The unlock schedule is published in advance, so the price may fall early once buyers read it carefully.`,xe="What is FDV?",Ce="It falls. With the same transactions, doubling the velocity halves the total token value needed in circulation.",Se="Is a token holder a shareholder?",Ee="It requires several people to sign before money is spent, so one person cannot take it all.",Ie="cash",je="unearned revenue",qe="IAS 38 applies when it is not held for sale in the ordinary course of business.",Le="800 million VND",We="500 million VND",Oe="An impairment reversal is limited to the original cost of 800 million. The excess is recorded only on sale.",Ne="velocity",ze="Total supply 500 million tokens, 50 million in circulation, price 0.02 USD. How many times the circulating market cap is the FDV?",Pe="10 times",Ve="Market cap is 1 million USD and FDV 10 million USD. The ratio is 500 divided by 50.",Be="Why are token holders usually not protected like shareholders?",He="stop the sale, ask a lawyer and test the product without a token",Me="rename the token as reward points and then sell it",Ue="A lock-up period for the team's tokens",Re=`> Question for this lesson: **the contract lets each wallet claim only once. Why can one student still claim ten times?**

After this lesson you can write a contract that uses your token, draw up a test table and point out loopholes *(CLO1, CLO3, CLO4)*.

## 1. The task

The class wants to give 10 LHT to everyone who checks in. Requirements: each wallet claims once, the contract pays by itself, and anyone can check.

\`\`\`solidity
// SPDX-License-Identifier: MIT
pragma solidity ^0.8.20;

import {IERC20} from "@openzeppelin/contracts/token/ERC20/IERC20.sol";

contract DiemDanh {
    IERC20 public immutable token;
    uint256 public constant THUONG = 10 * 10 ** 18;
    mapping(address => bool) public daNhan;

    constructor(address diaChiToken) {
        token = IERC20(diaChiToken);
    }

    function nhanThuong() external {
        require(!daNhan[msg.sender], "Da nhan");
        daNhan[msg.sender] = true;
        require(token.transfer(msg.sender, THUONG), "Chuyen loi");
    }
}
\`\`\`

- \`IERC20\`: an **interface** that lets this contract talk to the token contract.
- \`mapping\`: a notebook of which addresses have claimed.
- \`msg.sender\`: the address calling the function.

## 2. Deploying and funding the reward

1. Deploy \`LopHocToken\` first and copy the contract address.
2. Deploy \`DiemDanh\` (attendance) and paste that address into the \`diaChiToken\` box.
3. From \`LopHocToken\`, call \`transfer\` to send 1,000 LHT to the address of \`DiemDanh\`. Remember to add 18 zeros.
4. Switch to another account in the list and call \`nhanThuong\` (claim reward).

> [!EXAMPLE] Example 1: A test table we have run
> **Calling \`nhanThuong\` before funding:** fails, because the contract has no tokens.
> **Fund 1,000 LHT and make call 1:** success, the wallet receives 10 LHT.
> **The same wallet makes call 2:** fails with the message \`Da nhan\` (already claimed).
> **The fund is enough for:** 1,000 divided by 10 = 100 wallets.
> **The class has 120 people:** person number 101 is rejected. Another 200 LHT is needed.
> **Lesson:** write the test table before the code. Each row has the situation, the expected result and the actual result.

## 3. Does the order of the lines matter?

Very much. Notice that the contract writes \`daNhan = true\` **before** sending the tokens. This rule is called **check, record, then call outside**.

> [!EXAMPLE] Example 2: A re-entrancy attack
> **Suppose** a treasury contract has 100 ETH, pays first and records later.
> **An attacker** deposits 1 ETH, then withdraws through a contract of their own.
> **On receiving 1 ETH,** the attacker's contract immediately calls withdraw again. The record is not updated yet, so it is allowed.
> **This repeats** until the treasury is empty or the gas runs out.
> **If the record comes first:** the second call sees a balance of 0 and is rejected.
> **This is** the kind of bug that cost The DAO about 3.6 million ETH in 2016.

Ordinary ERC-20 tokens do not call the recipient back, but some extended tokens do. Writing the right order from the start is the cheapest habit there is.

## 4. The loophole is in the design

The code runs correctly but still misses its purpose. The contract recognises **wallets**, not **people**. A student with ten wallets will collect 100 LHT. That answers the opening question, and it is the Sybil attack you met in Chapter 1.

| Fix | Strength | Weakness |
| :--- | :--- | :--- |
| The lecturer uploads a list of allowed wallets | Simple | Laborious, centralised |
| Each person gets their own signature from the lecturer | No list on-chain | The signing key must be protected |
| Use a verifiable identity credential | Reusable, exposes less | Needs identity infrastructure |

Notice two more things. The contract has no function to take back leftover funds, so remaining tokens are stuck forever. Wallet addresses and attendance are public, so do **not** match students' names with wallets and post the list online.

## 5. A checklist before you call it done

1. Each function: who may call it? Can anyone call it who should not?
2. Each number: is it multiplied by 18 decimal places? Is there a cap?
3. Each outside call: was the record written first?
4. What happens when funds are left over, run short or expire?
5. Can someone else understand the code? Ask a friend outside the group to read it.`,Fe="A shared convention for the functions of fungible tokens, so every wallet and application can use them.",Xe="Why multiply by 10 to the power of 18?",Ge="A blockchain stores no decimals. ERC-20 usually uses 18 decimal places, so 1 token is 1 followed by 18 zeros.",Qe="How does the Remix VM differ from Sepolia?",$e="One person can create many wallets. Counting people needs a list or an identity credential.",Ye="ERC-721 is for NFTs. SHA-256 is a hash function and IPFS is used to store files.",_e="So that a repeat call right after is rejected",Ke="Because Solidity requires alphabetical order",Ze="wallets have no names",Je="transactions are recorded publicly",en="What must you never do during the exercises?",nn="Send your wallet's recovery phrase to someone else",tn="Create a new wallet only for study",on=`> **AI use level: AI-1 (AI-assisted).** You may use AI for suggestions, style editing and finding errors in code. You must be able to explain every line of code you submit. At the end of your submission, state which tool you used, what you used it for, and what you verified and changed.

## Requirements

A group of 3 to 5 people creates **a test token** and **a smart contract that uses it**, then presents them with digital content *(CLO1, CLO2, CLO3, CLO4, CLO5)*.

**The submission has five parts:**

1. **Idea:** what the token is for in a small community, and why ordinary reward points are not used.
2. **Tokenomics:** total supply, cap, allocation, unlock schedule, who holds the right to issue.
3. **Source code** of the token and the contract, running on the Remix VM or Sepolia. Include a **test table** with at least 6 rows, at least 3 of which must be rejected cases.
4. **Digital content:** an introduction page and a video of 60 to 90 seconds, with the line "test token, no value".
5. **Group log:** who did what, which disagreements arose and how the group settled them.

**Compulsory limits:** no deployment to the main network, no real money, no offering or promise of profit, no exposed private keys or recovery phrases.

**Before submitting, check for yourselves:** does the code compile with version 0.8.30, do token amounts include the 18 decimal places, do you have the right to use the images and music?

**How to submit:** paste the link to the folder (viewing allowed) and a summary of 200 words.`,an="Members give reasons, listen, settle disagreements and reach shared decisions with justification.",sn="The token and contract pass the test table, the tokenomics make sense, and the digital content is honest and stays within the safety limits.",rn="Explains concepts correctly, with a calculation, a real case and a legal rule still in force.",ln="the miner's public key",hn="A classic BFT network has 31 nodes. The largest number of cheating nodes it can tolerate is:",cn="31 minus 1 is 30, divided by 3 is 10.",dn="The right to propose blocks is tied to locked money instead of machines and electricity",un="the oracle supplied wrong data",mn="Quadratic voting without identity checks",pn="Give the five wallets more tokens",yn="When no one keeps a private key",gn="720 million VND",fn="330 million VND",wn="A CBDC used only for settlement between banks is called:",bn="a retail CBDC",kn="The retail CBDC is the one for the public.",vn="open-source code always fails",Tn="sea transport needs no documents",An="5 million USD",Dn="30 months",xn="6.7 months",Cn="In a token contract, holding the onlyOwner right in a multi-signature wallet helps to:",Sn="invite more friends to get the bonus",En="give up because technology changes fast",In="Welcome to the course Blockchain in Digital Economics (079782)!",jn={"1o005eaiyo5":`## 1. What will this course help you do?

After 6 chapters you can explain how a blockchain works, know when **not** to use one, read the economic design of a token, and create a token and a smart contract yourself in a test environment.

The course follows the syllabus of **Blockchain in Digital Economics (079782)**, 3 credits, **150 hours**: 60 guided hours and 90 hours of self-study. There are no prerequisites. You do not need to know programming beforehand.

**Reading list from the syllabus:**

- Melanie Swan (2018, Vietnamese translation), *Blockchain: Blueprint for a New Economy*. This is the main text.
- Marc Beckman (2022, Vietnamese translation), *The Comprehensive Guide to NFTs, Digital Artwork, and Blockchain Technology*.
- Vyas, Beije and Krishnamachari (2019), Tapscott and Tapscott (2018), Prusty (2018), Gaur et al. (2018), Antonopoulos (2017) for further reading.

Most of these books were printed before Ethereum moved to PoS and before Vietnam had a law on digital assets. The course has updated its figures and law to 12/2026.

## 2. How should you study each chapter?

1. **Read the opening question** and try to answer it for one minute before reading on.
2. **Watch the video**, read the lesson and redo the examples on paper or in a spreadsheet.
3. **Go through the flashcards** once right after studying and once two days later.
4. **Take the quiz.** Below 70%, read the explanations, review the lesson and try again.

Set aside about 15 hours a week for one chapter. Week 7 has 60 hours for group practice and the essay. Asset prices in the examples are **assumptions** chosen for easy calculation, unless a source is given.

## 3. Assessment

| Component in the syllabus | Weight | On this platform |
| :--- | :---: | :--- |
| Continuous: group work | 30% | Group token assignment in Chapter 6 |
| Midterm: presentation | 20% | Presentation in Chapter 4 |
| Final: essay | 50% | Essay in Chapter 6 |

The syllabus has no multiple-choice exam. The quizzes here help you check yourself. The overall score **on the platform** has three parts: assignments 50%, quizzes 30% and lesson completion 20%. If you take this course at your university, your lecturer decides the official grade with the weights 30, 20 and 50. The open course certificate requires completing at least 80% of the lessons and a score of 4.0 out of 10.

## 4. Four safety rules

- **Use test environments only.** No step of this course needs real money.
- **Keep your recovery phrase and private key secret.** The editorial team and lecturers will never ask for them.
- **Do not offer tokens** to anyone, friends included.
- **This course gives no investment advice.** Project names are examples, not recommendations.`,"10k9ox10ahn":"The report [Blockchain Technology Overview, NISTIR 8202](https://csrc.nist.gov/pubs/ir/8202/final) is free to read. Read the parts on hashing and consensus with Chapter 1, and the part on application considerations with Chapters 3 and 4.",odywjn66rf:e,y8jcndcv5l:n,"222l0qfdetz":`> Question for this lesson: **thousands of computers do not know each other; some break, some lie. How do they agree on one ledger?**

After this lesson you can analyse the strengths and weaknesses of consensus mechanisms and choose one that fits a situation *(CLO1, CLO2)*.

## 1. The Byzantine generals problem

Generals surround a city and can only communicate by messenger. They must all attack or all retreat. Some generals are traitors and send conflicting messages. How can the loyal ones still act together?

In a computer network, a "traitor" is a node that is broken, slow or cheating on purpose. A system that still works correctly with such nodes has **Byzantine fault tolerance (BFT)**. With classic BFT algorithms, tolerating $f$ cheating nodes requires at least:

$$n = 3f + 1$$

> [!EXAMPLE] Example 1: How many nodes are needed?
> **A bank wants to tolerate 1 cheating node:** it needs 3 × 1 + 1 = 4 nodes.
> **To tolerate 3 nodes:** it needs 10 nodes.
> **The network has 12 nodes:** 12 minus 1 is 11, divided by 3 is 3.67. Take the whole part: it tolerates 3 nodes.
> **The network has 49 nodes:** 48 divided by 3 is 16 nodes.
> **Note:** 49 nodes run by one organisation still mean only one decision maker. Ask **who** runs the nodes, not only **how many** there are.

## 2. What does a consensus protocol do?

A **consensus protocol** answers three questions: who may propose a block, when a block counts as final, and what a cheater loses. The third matters most. In an open network anyone can create thousands of fake identities, which is called a **Sybil attack**. So the right to write must be tied to something costly.

## 3. PoW: proof of work

**Miners** race to find the number, as in Example 1 of Lesson 1.1. Whoever finds it first writes the block and receives a reward. The difficulty adjusts itself so that Bitcoin has one block every 10 minutes on average.

- **Strengths:** running since 2009, simple rules, open to anyone with a machine and electricity.
- **Weaknesses:** heavy electricity use, expensive specialised machines, miners concentrated in large pools.

The electricity is not wasted for nothing: it is the fence that makes attacks expensive. But society may ask whether a cheaper fence would be good enough.

## 4. PoS: proof of stake

Participants **lock up money** as collateral. The software picks a block proposer at random, and the chance of being picked rises with the amount locked. A cheater has part of the stake **slashed**.

Ethereum moved from PoW to PoS on 15/09/2022. According to ethereum.org, energy consumption fell by about **99.95%**.

> [!EXAMPLE] Example 2: How long until a small validator gets a turn?
> **Assumption:** the network has 1,000,000 validator slots, each locking 32 ETH. There is one block every 12 seconds.
> **Blocks per day:** 86,400 divided by 12 is 7,200.
> **Average wait for one slot:** 1,000,000 divided by 7,200, about 139 days.
> **So** people with little money often pool it in a shared service. When a service grows large, power concentrates again.
> **Conclusion:** PoS solves the electricity problem, but it does not solve concentration by itself.

## 5. Quick comparison

| Mechanism | The right to write is tied to | Suits | Weak point |
| :--- | :--- | :--- | :--- |
| PoW | Machines and electricity | Open networks that need neutrality | Power-hungry, slow |
| PoS | Locked money | Open networks with many applications | The rich have more influence |
| PoA (proof of authority) | Licensed identity | Networks of agencies and companies | You must trust the chosen group |
| Classic BFT | A list of known nodes | Small groups that need speed | Slow with many nodes |

No mechanism is best for everything. A global payment network needs neutrality. A country's diploma verification network may need clear identities and more speed.`,zgqpts50ia:t,a0jqd0f9ak:o,"1ghskm96iiw":"Fixed, one-way, sensitive to small changes, and hard to find two inputs with the same result.",jlsdmkl2wg:a,dkk5o8hzwg:s,"5ruvhie1n1":"How many nodes does a classic BFT network need to tolerate f cheating nodes?",fp3vwtph45:i,"2clrw5gvi47":"How do PoW and PoS differ?","280kllectz":"PoW ties the right to write to machines and electricity. PoS ties it to locked money that can be slashed.","4xnuvk2lad":"What is a Sybil attack?","1prfcwzme1s":"One person creates many fake identities to gain influence. Consensus resists it by making each slot costly.","2azeauiaylt":"How does a coin differ from a token?","1gw4x21pt6h":"A coin is the native currency of a blockchain. A token is created by a contract on an existing blockchain.","1bxss51i3vh":"How does a stablecoin differ from a CBDC?","1zuifel2co1":"A stablecoin is issued by a company or protocol. A CBDC is issued by a central bank and is a liability of the state.",wc3xe6iiyv:r,k5zv2492b0:l,"1rgny0mzahp":"the miner's name",ooge1tos5z:h,"3fxjg9zd6":"a password shared by the nodes",zr772egx63:c,pz5qf10mjy:d,xiu1extk8g:u,"1mjkcsjl6cf":"Hashing works only on numbers","2409wzpm6i9":"Encryption can be undone with a key, while a hash has no key to undo it","1jrrt1dwra6":"Hashing makes the data longer","2fwvcxc7i65":"Encryption is two-way if you have the key. Hashing is one-way.","26565g6r1jh":"A bank consortium uses a classic BFT algorithm and wants to tolerate 5 cheating nodes. It needs at least:","11r00yogrnz":"10 nodes","23n31ryath0":"11 nodes","2cvjclrh7fd":"15 nodes","7ppj4yor38":"16 nodes","98o2s0mig1":"3 × 5 + 1 = 16 nodes.","2x27h4y670":"Why does an open network not give each computer one vote?","1oogmvwnscj":"Because computers cannot count votes",q8dj4v2nzl:m,"1vs6f1b5lge":"Because international law forbids it","16h71eswxh3":"Because votes take up a lot of storage","20gedoa0lqh":"That is a Sybil attack. PoW and PoS tie the right to write to something costly.","7oua8jmm9a":"Each validator slot locks 32 ETH, the network has 720,000 slots and 7,200 blocks a day. On average, how often does one slot propose a block?","26yd8dw7hx0":"Every 10 days","1z0058rush1":"Every 32 days","1cgjjbe5f52":"Every 100 days",w4qr00o4wq:p,"7ifswxo9eq":"720,000 divided by 7,200 is 100 days.","2g2n78w0xvg":"Which type is a liability of a central bank?","2bqg8s0pxg2":"A meme coin","51aupvl493":"A CBDC is issued by a central bank. The other three are not.","1ech6e53jlm":"A token has 500 million units and a last price of 200 VND. The liquidity pool holds 100 million VND. Which statement is correct?",wtjy5wgavw:y,"55nm6qgkef":"The market cap is 100 million VND",maz26gwep8:g,"1wth2g486v4":"The project has received 100 billion VND in cash",ljiplev4rj:f,fvvnbzpmie:w,"1ay5g4x8d5h":"Agree, because a blockchain cannot be wrong","3c1y31slru":"A blockchain preserves what was written, but the data entered can still be wrong","1fepiemc3jy":"Wrong, because anyone can edit a blockchain","1nwvjgrl5bp":"Agree if the network uses PoS","1c9q9gbcner":"Immutability protects data after it is written. It does not verify the goods in the real world.","1ajwx3w30f1":`> Question for this lesson: **you must pledge 20,000 USD to borrow 12,000 USD. Who would borrow like that, and when do they lose the collateral?**

After this lesson you can explain how decentralised finance works and calculate the liquidation point of a loan *(CLO1, CLO2)*.

## 1. From money to financial services

Blockchain 1.0 moves money. **Blockchain 2.0** adds conditions to the transfer: when, to whom, and if what happens. From this came **decentralised finance (DeFi)**: financial services run by smart contracts instead of an institution.

| Service | Traditional way | DeFi way |
| :--- | :--- | :--- |
| Exchanging currency | A counter or an order-matching exchange | A liquidity pool that sets the price itself |
| Borrowing | Income and credit history are checked | Collateral worth more than the loan |
| Saving | The bank pays interest, with deposit insurance | Interest moves with supply and demand, no deposit insurance |
| Opening hours | Office hours | All day |

The contract does not know who you are, so it cannot chase you for a debt. It trusts only the assets that are locked.

> [!EXAMPLE] Example 1: A collateralised loan and its liquidation point
> **The borrower locks** 10 ETH at an assumed price of 2,000 USD. Collateral: 20,000 USD.
> **They borrow** 12,000 USD in stablecoins, or 60% of the collateral value.
> **Protocol rule:** the loan may not exceed 80% of the collateral value.
> **Liquidation point:** 10 × price × 80% = 12,000, so the price is 1,500 USD.
> **Tolerable fall:** from 2,000 to 1,500 is 25%.
> **When the price hits 1,500,** the contract lets someone else repay the debt and take the collateral at a discount. No one calls to remind you.

That answers the opening question. The borrower needs cash but does not want to sell the asset yet. The price is having to watch the market day and night.

**Risks specific to DeFi:** bugs in the code, manipulated price data, stablecoins losing value, administrators with hidden powers, and fake interfaces.

## 2. Crowdfunding

On an ordinary crowdfunding platform, a company holds the money and makes the rulings. With a smart contract, the rules are written in advance:

- **Target met before the deadline:** the money goes to the project.
- **Target missed:** each person withdraws their own share.
- **By milestone:** money is released in stages when contributors vote yes.

For example, the target is 500 million VND and only 400 million has been raised at the deadline. The contract opens refunds and the project cannot touch the money. But the contract **cannot** force the project to build the product after it has been paid. That still needs reputation, law and supervision.

## 3. Prediction markets

In a **prediction market** people trade "shares" of an event. A "Yes" share pays 1 USD if the event happens and 0 USD if it does not.

> [!EXAMPLE] Example 2: What does the price tell us?
> **Price of a "Yes" share:** 0.62 USD. The market estimates the chance at about 62%.
> **Someone who believes the chance is 70%:** the expected value is 0.70 USD, which is 0.08 USD above the purchase price.
> **If the true chance is only 50%:** the expected value is 0.50 USD, an average loss of 0.12 USD per share.
> **Economic meaning:** the price gathers information scattered among many people.
> **Limits:** with few participants the price is easy to manipulate, and a trusted source must announce the result.

Melanie Swan mentioned prediction markets using Bitcoin as an application of Blockchain 2.0. Today most use stablecoins. Legally, many countries treat them as betting or derivatives. In Vietnam, betting outside licensed forms is illegal. You study this to understand the mechanism, **not** to place money.`,"26wv3hfpl9x":`> Question for this lesson: **a contract pays insurance automatically when a flight is late. If the flight data source is wrong, who bears the loss?**

After this lesson you can describe how a smart contract runs, calculate gas fees and point out weak spots in a design *(CLO1, CLO2)*.

## 1. Smart contracts

A **smart contract** is a program stored on a blockchain that runs when someone calls it and the conditions are met. Nick Szabo, who coined the term, compared it to a vending machine: put in enough money and the drink drops, with no seller needed.

The name misleads in two ways:

- **It is not smart.** It does exactly what is written, bugs included.
- **It may not be a contract.** Legal force also depends on the law, the parties' intent and their capacity to sign.

## 2. Smart property

**Smart property** is an asset whose ownership or right of use is controlled through a blockchain. For example, the lock of a rental flat opens only for the wallet address that has paid this week's rent.

The hard part is the joint between the two worlds. The token says the flat is yours, but does the land registry recognise it? If the law does not, the token is only a promise.

## 3. Ethereum: a Turing-complete virtual machine

The **Ethereum Virtual Machine (EVM)** is the environment that runs contracts. Every node runs the same code and must reach the same result. **Turing-complete** means the language is powerful enough to write any algorithm, loops included.

An endless loop could freeze the whole network. Ethereum solves this with **gas**: every computation costs some gas, and when the gas runs out the program stops.

$$\\text{Fee} = \\text{gas used} \\times (\\text{base fee} + \\text{priority fee})$$

The base fee is burned and the priority fee goes to the validator. One **gwei** is one billionth of an ETH.

> [!EXAMPLE] Example 1: Fees change with rush hour
> **Transferring a token** takes about 65,000 gas. Assume 1 ETH is 2,000 USD.
> **Quiet time:** base fee 3 gwei, priority 1 gwei. In total 65,000 × 4 = 260,000 gwei, which is 0.00026 ETH, or 0.52 USD.
> **Busy time:** 50 plus 2 gwei. In total 65,000 × 52 = 3,380,000 gwei, which is 0.00338 ETH, or 6.76 USD.
> **Observation:** the fee does **not** depend on the amount sent. Sending 5 USD or 5 million USD costs the same gas.
> **Consequence:** small payments do not suit the main network at busy times. People move to layer 2 networks.

## 4. Oracles: a window on the world

A contract cannot go online to look up flight times or the gold price. It needs an **oracle**, a service that brings outside data onto the blockchain.

> [!EXAMPLE] Example 2: Is flight delay insurance profitable?
> **Premium:** 50 thousand VND. **Payout for a delay over 2 hours:** 1 million VND. **Chance of delay:** 4%.
> **Expected payout:** 4% × 1 million = 40 thousand VND.
> **Oracle and gas fees:** 3 thousand VND. **Left over:** 50 − 40 − 3 = 7 thousand VND per contract.
> **The oracle wrongly reports delay on 1% of flights:** another 10 thousand VND paid out. The profit of 7 becomes a loss of 3 thousand VND.
> **Lesson:** data quality decides the result, even with perfect code.

So who bears the loss when the source is wrong? The code will still pay. The designer must settle this in advance: use several sources, allow time for complaints, and name someone to settle disputes.

## 5. Protocols, wallets and tools

**Blockchain 2.0 protocol projects.** The early period had Colored Coins, Counterparty and Mastercoin (now Omni) built on Bitcoin, Ripple for interbank payments, and NXT, an early user of PoS. Ethereum won in contracts thanks to its general programming environment. Read old lists to see one thing: most new projects will disappear.

**A wallet** does not contain coins. It keeps the **private key** and signs transactions.

- **Self-custody wallet:** you hold the key and a recovery phrase of 12 or 24 words. Lose the phrase and you lose the assets.
- **Custodial wallet:** an exchange holds them for you. Convenient, but if it collapses you become a creditor.
- **Hardware wallet:** the key stays in a separate device and never leaves it.
- **Contract wallet:** allows several signatures, spending limits and recovery through people you trust.

**Development platforms and APIs:** Remix lets you write code in the browser, while Hardhat and Foundry suit larger projects. Node providers let applications read the blockchain through an API without running their own machine. Block explorers such as Etherscan let anyone look up transactions.`,euc17y2n92:b,edx4upps8b:k,l1o9su8z5x:v,"1cjsqwf2uok":"How is the gas fee calculated?","1fei21hik6":"Gas used times the sum of the base fee and the priority fee. It does not depend on the amount sent.","63znkre6wj":"What does an oracle do?","1n350ps8nwn":"It brings outside data such as prices, weather and flight times onto the blockchain for contracts to use.","1eq4k518ozx":"Why do DeFi loans usually need collateral worth more than the loan?",maezqajzlg:T,z2jkc1yfhw:A,"25a52xm51jf":"The private key used to sign transactions. The balance is on the blockchain.",vnziwolawd:D,"210kgldpf0n":"A DAO is an autonomous organisation in general. A DAC has a business goal and shares benefits like a company.","1izscm4gp4v":"How should large files be stored?","1gkxicon7mt":"Off-chain, with only the hash written to the blockchain to check integrity.","16co6b6jfi8":"What does Turing-complete mean?",xuwyidwwwf:x,"1hhuri94nu3":"Which component brings weather data into a smart contract?","1891os0zq8c":"A hardware wallet",wjmj9velrl:C,pia2pa8p8a:S,"1epu8b38eg0":"A borrower locks 8 ETH and borrows 9,600 USD. The loan may not exceed 80% of the collateral value. At what ETH price is the loan liquidated?","13jnxzzt53t":"8 × price × 80% = 9,600, so the price is 1,500 USD.",vsnjg2lftg:E,"24ctl9dzd9s":"To pay programmers' salaries",wpb545w2ew:I,"1lr4wykl3h4":"To encrypt transaction content","9nzbgav86y":"To pay for computation and stop programs from running forever","29tormo3q8u":"A Turing-complete virtual machine allows loops. When the gas runs out, the program stops.","27capd714de":"A transaction uses 50,000 gas, base fee 18 gwei, priority 2 gwei, 1 ETH is 2,000 USD. The fee is:","247bxdr7srw":"50,000 × 20 = 1,000,000 gwei = 0.001 ETH, or 2 USD.","24a3vgryteo":"In a self-custody wallet, what must you keep absolutely secret?","976iwco38f":"the wallet address","1en686mrh25":"the transaction ID","1njw6z3eufi":"the recovery phrase","1yz5l5mz6rd":"the network name","1n995jpbda8":"Whoever has the recovery phrase controls the assets. The address and transaction ID can be public.","28gprk2ypy5":"In a DAO, 200,000 tokens are voted on a proposal, 150,000 of them by 3 large wallets. Which statement is correct?",jep1kgst9t:j,o840iwcdjx:q,"93cbt83cma":"Three wallets hold 15% of the votes",aileb5s4m9:L,"1eip9io1m4l":"150,000 divided by 200,000 is 75%. Measure real power instead of looking at the name.","1htjuyw8no0":"Your group is building a digital art gallery app. A sensible way to store the art is to:","2c5o16nm3ht":"write every image in full to the main network",nkglppjhlf:W,euucw83e7n:O,wy489dhkb2:N,"69j8ock4ww":"Large data goes off-chain to save money. The on-chain hash helps check whether an image was changed.","1w8gb7z72yi":"What did the 2016 The DAO event show?","19spop11oux":"A bug in code can lose money, and the community still has to make a decision",p8rgpgspoj:z,tqirmz9jti:P,"1t7dotrhkif":"DAOs are banned worldwide","1txnpi9iacp":"The community split the chain to return the money. Code does not replace every human judgement.","16jk7fa6c8e":`> Question for this lesson: **a university issues 5,000 diplomas. How can an employer anywhere check one in seconds, at a cost of less than one USD?**

After this lesson you can design a simple attestation service on a blockchain without exposing personal data *(CLO1, CLO2)*.

## 1. A different way to organise activity

**Blockchain 3.0** covers applications beyond money and finance: administration, health, science, education, culture. Swan argues that blockchain is a new model for coordinating activity very efficiently. Three things create that efficiency:

- **Less reconciliation:** the parties look at the same ledger instead of sending files back and forth.
- **Automatic coordination:** when a condition is met, the next step runs by itself.
- **Wide reach:** people in many countries take part under the same rules.

The efficiency appears only when **many parties use it together**. A company that sets up a blockchain for itself alone usually just has a slower database.

## 2. Censorship-resistant organisation and decentralised domain names

The ordinary domain name system is run by organisations. They can take back a domain by order of a court or an authority. **Decentralised domain names** record the ownership of a name on a blockchain. Namecoin was the first project, and ENS on Ethereum is more widely used. ENS also turns a wallet address of 42 characters into a readable name such as \`lophoc.eth\`.

Censorship resistance has **two sides**. It protects journalists where information is suppressed. It also makes it hard to remove scam sites or child abuse material. A professional must weigh both sides and obey the law where they work.

In practice many points of control remain: browsers, servers, app stores. "No one can take it down" is rarely completely true.

## 3. Digital identity

Today you hand over a photo of your ID card to many places. Each one is a possible leak. **Decentralised identity** divides the roles again:

1. **The issuer** (a university, an agency) digitally signs a credential.
2. **The holder** (you) keeps the credential in a wallet.
3. **The verifier** (an employer) checks the signature without calling the issuer.

A **DID** is an identifier that you control. A **verifiable credential (VC)** is a digitally signed document. A **zero-knowledge proof (ZKP)** lets you prove "I am over 18" without giving your date of birth.

The key rule: **do not write personal data to a blockchain**, even hashed. ID card numbers have a limited number of possibilities, so an attacker can hash them one by one to find yours.

## 4. Digital art and attestation services

To prove that a design existed on a certain date, you hash the file and write the hash to a blockchain. This is **proof of existence**. It can be used to notarise documents, protect intellectual property and mark digital works.

Its limit: it proves that **the file existed at that time**, not that **you are the author**. Someone who copied it could have recorded it first. So it is supporting evidence and does not replace copyright registration.

> [!EXAMPLE] Example 1: Recording 5,000 diplomas in one transaction
> **Way 1, one transaction per diploma:** 5,000 × 50,000 gas = 250,000,000 gas. At 4 gwei that is 1 ETH. Assuming 1 ETH is 2,000 USD, it costs 2,000 USD.
> **Way 2, a Merkle tree:** hash each diploma, pair the hashes and hash again, repeating until one root hash is left.
> **Write only the root:** 50,000 gas, which is 0.0002 ETH, or 0.4 USD.
> **Each student keeps** the diploma and about 13 hashes along the path, because 2 to the power of 13 is 8,192, more than 5,000.
> **The employer** hashes the diploma, combines it with the 13 hashes and compares the result with the root on-chain.
> **What is still missing:** a list of revoked diplomas, and certainty that the root was written by the university.

That answers the opening question: 0.4 USD for 5,000 diplomas, and not one name is made public.`,"1zxq9hfvcer":`> Question for this lesson: **pay learners when they can read, instead of paying for the class in advance. Which way helps more people?**

After this lesson you can analyse the benefits and risks of blockchain in the public sector and in research *(CLO1, CLO2, CLO5)*.

## 1. Blockchain government

Common ideas: land registration, elections, licences, public procurement, conditional benefits. What a blockchain does well is **leave traces that are hard to erase** and let many agencies check the same records.

What it cannot do: judge between two people who claim the same plot of land, or stop an official from entering wrong data. In elections a vote must be both secret and countable. A phone infected with malware can change the vote before it reaches the chain. So many security experts still advise keeping paper ballots.

> [!TIP] Vietnam perspective
> At the NDAChain launch on 05/12/2026 the Prime Minister named three priority areas: **diplomas and certificates**, **electronic licences** and **traceability**. The Ministry of Education and Training and the Ministry of Justice were asked to pilot diploma verification on the chain. The VNUID platform for identity, authentication and product traceability is in trial operation. In these areas many parties check the same thing, so they suit blockchain better than one agency's internal work.
> Source: [Ha Tinh portal, citing the Government newspaper (in Vietnamese)](https://hatinh.gov.vn/vi/bai-viet/thu-tuong-du-le-cong-bo-van-hanh-san-du-lieu-quoc-gia-nen-tang-chuoi-khoi-quoc-gia)

## 2. Community science

Many studies need great computing power: protein folding, searching for astronomical signals, climate simulation. People can lend their machines when idle. Blockchain adds a transparent way to **record and reward** contributors. Gridcoin is a long-standing example.

Another direction is **decentralised science (DeSci)**: a community raises funds and votes on topics. The risk is that topics that are easy to understand and promote crowd out important but dry ones.

## 3. Genomics and health

Genetic data is very valuable for drug research and extremely sensitive. You can change a password, but not your genes. Your genes also reveal things about your relatives, who have never given consent.

A sensible model for health care:

- **Medical records** stay in the hospital's secure system.
- **The blockchain** holds only a log of access rights: who may view, since when, whether it has been revoked.
- **Patients** grant and withdraw access with their own wallets.
- **Emergency care** has an emergency access path that is logged for later review.

The right to have personal data deleted conflicts with a ledger that cannot be erased. That is why the real data must stay off-chain.

## 4. Education: Bitcoin MOOCs and literacy contracts

Swan proposed combining open online courses with smart contracts. A donor locks money in a contract. Learners who reach a milestone are paid directly. She called these smart **literacy** contracts.

> [!EXAMPLE] Example 1: Paying for results
> **Budget:** 100 learners × 1.2 million VND = 120 million VND.
> **Milestones:** 30%, 30%, 40%, or 360, 360 and 480 thousand VND.
> **Results:** 80 people pass milestone 1, 60 pass milestone 2, 50 pass milestone 3.
> **Actual spending:** 80 × 0.36 + 60 × 0.36 + 50 × 0.48 = 28.8 + 21.6 + 24 = 74.4 million VND.
> **Cost per person who finishes:** 74.4 divided by 50 = 1.488 million VND.
> **If everything were paid in advance:** 120 divided by 50 = 2.4 million VND.
> **The remaining 45.6 million** opens new classes.

Paying by milestone helps more people on the same budget. But it needs three conditions: a test that is hard to cheat, learners with some money for travel at the start, and teachers who do not abandon slow learners. It should also be said plainly: a bank and a reputable fund can do most of this. Blockchain is worth using only when donors and learners are in many countries and lack an intermediary both sides trust.

## 5. Scientific publishing

The publishing process has several weak points: peer review is slow and rarely credited, raw data is hard to check, and negative results are seldom published. Proposals using blockchain include:

- **Time-stamping** the protocol and data before analysis, to stop people changing hypotheses after seeing the results.
- **Crediting peer review** with verifiable credentials.
- **Tracking versions** of a paper and retraction notices.

A blockchain cannot judge whether a study is good or bad. That still needs experts. Paying tokens for reviews may even make people write many careless ones.`,"14yx5u51c86":`> Question for this lesson: **a company spends 1.8 billion VND on a traceability blockchain and loses money. Why does the same project pay off when five companies do it together?**

After this lesson you can decide whether a problem needs a blockchain and defend the choice with numbers *(CLO2, CLO3)*.

## 1. Six questions before choosing

1. Do you need to **store shared data**?
2. Do **several parties write** to it?
3. Do the parties **lack trust** in each other?
4. Is it true that you **cannot find** an intermediary everyone trusts?
5. Does the data need a **history that is hard to change**?
6. Can the data **go on-chain** without violating privacy?

A single "no" to the first four questions means an ordinary database is the better choice: cheap, fast, easy to correct, and easy to find people to run.

| Situation | Use | Why |
| :--- | :--- | :--- |
| Stock control in one shop | A database | Only one party writes |
| Internal grades at a university | A database with a log | The university is trusted |
| Verifying diplomas across countries | Blockchain or digital signatures | Many verifiers, no common authority |
| A shared fund for a group in many countries | Blockchain | No convenient common bank |

Do not forget **digital signatures**. Many "anti-forgery" problems need only a digitally signed file, not a chain of blocks.

## 2. Lessons from projects that stopped

**TradeLens** was a supply chain platform by Maersk and IBM, launched in 2018. On 29/11/2022 the two companies announced it would close in early 2023. The technology worked, but it did not reach commercial viability and never won the cooperation of the whole industry. Rival shipping lines were reluctant to put data into a platform co-owned by Maersk.

**The Australian Securities Exchange (ASX)** stopped its project to replace its clearing system with a distributed ledger in November 2022, although it had been announced in 2016. Press reports at the time put the cost at about 170 million USD. The old system still worked, while the new one was too complex.

Source: [Blockworks](https://blockworks.com/news/ibm-maersk-snuff-blockchain-tradelens-lack-interest), [CoinDesk via Yahoo](https://malaysia.news.yahoo.com/ibm-australian-stock-market-blockchain-202735137.html).

What they share: the hardest part is not the code but the parties' **governance and incentives**.

> [!EXAMPLE] Example 1: One company or five?
> **Blockchain cost over 5 years:** 800 million to build, 200 million a year to run. In total 1,800 million VND.
> **Benefit for each company:** 250 million a year in fewer disputes. Over 5 years that is 1,250 million.
> **Going alone:** 1,250 − 1,800 = a loss of 550 million.
> **Compared with an ordinary database:** cost 800 million, benefit 750 million, a loss of 50 million. Still less bad.
> **Five companies share the cost:** each pays 360 million, gains 1,250 million and profits by 890 million.
> **The most important assumption:** all five companies really take part and enter correct data.

That answers the opening question. The value lies in the network, not in the software.

## 3. Saying "no" convincingly

When your boss wants "blockchain to look modern", do not argue about technology. Write one page with: how much the problem costs now, three options including doing nothing, the five-year cost, and what would change your mind. People agree with a comparison table more easily than with criticism.

> [!WARNING] Common mistakes
> **Writing hashed personal data on-chain and calling it safe.** Data with few possibilities can be found by trial.
> **Confusing proof of existence with authorship.** It only proves the file existed at that time.
> **Using "transparency" as the only reason.** A public website is transparent too.
> **Forgetting digital signatures and databases.** If the task asks for a comparison, include them all.

## Practice and end-of-chapter check

1. A university has 1,000 certificates. In a Merkle tree, about how many hashes does each certificate need for checking?
2. A fund has 60 million VND for 50 people, paying 50% at milestone 1 and 50% at milestone 2. 40 people pass milestone 1 and 30 pass milestone 2. How much is spent?
3. A cafe wants to use blockchain to record the working hours of 8 employees. What do you advise?

*Answers: (1) 2 to the power of 10 is 1,024, so about 10 hashes. (2) Each milestone is 0.6 million, so 24 + 18 = 42 million VND. (3) Not needed. Only one party writes and the owner is trusted, so a spreadsheet is enough.*

---

### Open resources for further reading
- [ethereum.org, Decentralized identity](https://ethereum.org/en/decentralized-identity/).
- [NIST, Blockchain Technology Overview](https://csrc.nist.gov/pubs/ir/8202/final), the part on application considerations.
- [ENS documentation on domain names on Ethereum](https://docs.ens.domains/).`,"190d8vepf4r":"The three roles in decentralised identity?","12s2ye50b6m":"The issuer signs the credential, the holder keeps it in a wallet, the verifier checks the signature.","1w11sras8ig":"What does a zero-knowledge proof (ZKP) do?","1n6v9wgk1cp":"It proves that something is true without giving the original data, for example being over 18 without the date of birth.","7vwnqmvnsk":"What does proof of existence prove?","2csrx8khxrv":"That a file existed at a certain time. It does not prove who the author is.","1v31ls0nsz7":"Why use a Merkle tree when issuing many diplomas?","1ihezq5g7pc":"Only one root hash goes on-chain, yet every diploma can still be checked.","172wb1rn1lv":"Why should medical records not be on-chain?","15xkrzpt6zj":"On-chain data is hard to delete and many people can read it, which conflicts with privacy and the right to deletion.","61jf6torl0":"When should you use an ordinary database?","2e21mixycpt":"When only one party writes, or when there is already an intermediary everyone trusts.","1dagd44l6mp":"Why did TradeLens stop?","210fktq5ykm":"It did not reach commercial viability and lacked the cooperation of the whole industry, although the technology worked.","16mfvm6s4hq":"In decentralised identity, a university that issues digital diplomas is:","1slixzzrwl0":"the verifier","1vs9dfv64fo":"the holder",ehuob35h26:V,"1pa7cylwl5a":"the miner","13pcn402h94":"The issuer digitally signs the credential. The student holds it and the employer verifies it.","2by57jr1tpw":"An artist writes the hash of a painting file to a blockchain. What does that prove?","1o5b0viswq6":"That the file existed at the time of writing","29j7i8uovy7":"That the artist is certainly the author","1lw8ra8ckx8":"That the painting is valuable","1vih1jwss46":"That no one may copy the file",kpsqlj3yt1:B,"1r0pj5m0xgr":"A university issues 2,000 diplomas and writes only the root of the Merkle tree. About how many hashes must each student keep to prove their diploma?","1ylvpqrp8ah":"2 to the power of 11 is 2,048, more than 2,000, so about 11 hashes.","1yv2wdimazd":"Why should a hashed ID card number not be written to a public blockchain?",qas5x4y6ou:H,fqg7yz01lr:M,ez9r1mixql:U,"1hwc6svtxmk":"Because the gas fee rises with the ID number","1gmi9wwa3g6":"An attacker hashes every possible number and compares. And data on-chain cannot be deleted.",hbqsi1od1p:R,"1mt4s46rghp":"500 thousand VND","1jtduwkiglh":"350 thousand VND",seezqicz56:F,yo2zgl8676:X,vt152o40tl:G,yw4ni7jeoh:Q,f5lykafwsw:$,rs955lchzv:Y,"321yfukwlm":"A department's duty roster",l0vs4sxsuf:_,"28xxyxvthhr":"Many parties write, none is the common owner, and the history must be hard to change.",oy0dutcafr:K,yyrk8y93ai:Z,"1xlazac2ics":'A hospital wants to put all patient records on a public blockchain for "transparency". You should:',"1pvsfd9n2oo":"support it, because transparency is always good","133u6jfrg4h":"support it if the hospital is rewarded with tokens","11q9zk7lbhu":"object and propose keeping the records off-chain, with only an access log on-chain",uixe9fs3f4:J,"1l7omshr3vu":"Health data is very sensitive and cannot be deleted once on-chain. Professional responsibility means stating the risk and an alternative.","1z1svlhpr5l":`> Question for this lesson: **a network handles only a few transactions a second. How could it serve half a million ticket taps in one hour?**

After this lesson you can point out the technical and policy limits of blockchain, and calculate when a shared ledger is worth the money *(CLO1, CLO2, CLO3)*.

## 1. Technical challenges: the hard triangle

A blockchain wants three things: **decentralisation**, **security** and **scalability**. Improving one often weakens another. Bigger blocks are faster, but small machines cannot keep up and fewer people keep the ledger.

The common solution is a **layer 2 network**: process transactions in bulk outside, then write a summary to the main network.

> [!EXAMPLE] Example 1: Bus tickets on a blockchain
> **Bitcoin** holds about 4,000 transactions per block, one block every 600 seconds. Speed: nearly 7 transactions a second.
> **Rush hour in an imaginary city:** 500,000 taps. Divided by 3,600 seconds, it needs 139 taps a second.
> **Writing directly to a network with 7 transactions a second:** it takes nearly 20 hours to process one rush hour.
> **Grouping 1,000 taps into one batch on layer 2:** 500 batches an hour are left, or 0.14 transactions a second on the main network.
> **The price:** passengers must also trust the layer 2 operator and the bridge between the two layers.

Four more challenges: upgrading the network without splitting the community, bugs in the code, attacks on bridges between chains, and a difficult user experience. One wrong character in an address can lose the money.

## 2. Public policy: what does the state care about?

- **Anti-money laundering:** exchanges must know who their customers are.
- **Investor protection:** disclosure and rules against manipulation.
- **Financial stability:** the collapse of a large stablecoin can spread to banks.
- **Tax:** when and at what value to tax.
- **Monetary sovereignty:** when people use foreign-currency stablecoins, monetary policy weakens.

Countries choose different paths. The European Union has the MiCA law for service providers and issuers. The United States has the GENIUS Act for payment stablecoins, signed on 18/07/2025. Some countries ban almost everything. Regulate too tightly and activity moves abroad; too loosely and ordinary people lose out.

Source: [Neural Wired, 8/2026](https://neuralwired.com/2026/08/15/genius-act-mica-stablecoin-rules-2026/).

## 3. Permissioned systems

| Criterion | Public | Permissioned consortium | Private |
| :--- | :--- | :--- | :--- |
| Who reads | Everyone | Members | One organisation |
| Who writes | Everyone under the rules | Approved members | One organisation |
| Speed | Low to medium | High | High |
| Main risk | Fees, exposed information | Collusion, governance deadlock | Almost an ordinary database |

Companies like permissioned systems because they know their partners and keep business secrets. In return they must negotiate: who may join, who pays, who changes the rules, and what happens to the data when someone leaves.

## 4. Blockchain economics: the cost of trust

The economists Catalini and Gans argue that blockchain lowers two kinds of cost: the **cost of verification** (checking whether a transaction is real) and the **cost of networking** (building a marketplace without a powerful intermediary). Use these two costs to assess a use case.

> [!EXAMPLE] Example 2: When is a shared ledger cheaper than pairwise reconciliation?
> **Pairwise reconciliation:** with $n$ companies there are n × (n − 1) divided by 2 pairs. Each pair costs 120 million VND a year.
> **Shared ledger:** a base fee of 300 million, plus 100 million for each company a year.
> **Three companies:** 3 pairs × 120 = 360 million. Shared ledger: 300 + 300 = 600 million. Pairwise is cheaper.
> **Five companies:** 10 pairs × 120 = 1,200 million. Shared ledger: 300 + 500 = 800 million. It saves 400 million.
> **Ten companies:** 45 pairs × 120 = 5,400 million. Shared ledger: 1,300 million.
> **The rule:** the number of pairs grows with the square, while the shared ledger grows in a straight line. The more members, the more worthwhile.

A **framework for assessing a use case** has five questions: who is losing money and how much, which cost does blockchain lower, who must change their habits, what is the option without blockchain, and what evidence would make us stop.

Back to the opening question: the main network does not need to record every tap. It only needs to settle the result of the whole batch.`,"2et2oa2yzqp":`> Question for this lesson: **if everyone could hold central bank digital money, what would happen to the commercial bank where you keep your savings?**

After this lesson you can analyse the effect of digital money on banks and compare the primary and secondary markets for crypto assets *(CLO2, CLO3)*.

## 1. Payments

Sending money abroad often passes through several correspondent banks. Each stage takes a fee and time. A stablecoin shortens the middle part, but both ends must still be exchanged for ordinary money.

> [!EXAMPLE] Example 1: Sending 200 USD home to the family
> **Traditional channel with an assumed fee of 6%:** it costs 12 USD, and the recipient gets 188 USD.
> **Stablecoin channel:** the 1% purchase fee is 2 USD, the network fee 0.5 USD, and the selling fee in the receiving country is 1% of 197.5, or 1.98 USD.
> **The recipient gets** about 195.5 USD. It saves 7.5 USD.
> **Not yet counted:** time to learn, the risk of sending to a wrong address, frozen exchanges, and each country's rules.
> **Conclusion:** the advantage lies in the middle. The two exchange points decide the real experience.

In Vietnam, stablecoins and crypto assets are **not a legal means of payment**. The example explains the mechanism and is not a guide to sending money.

## 2. Central banks and commercial banks

There are two kinds of CBDC. A **wholesale CBDC** is used between banks to settle with each other. A **retail CBDC** is held directly by the public. The second kind touches the role of commercial banks.

> [!EXAMPLE] Example 2: Deposits flowing into a CBDC
> **An imaginary bank:** deposits of 100 trillion VND, loans 85, easy-to-sell assets 15.
> **Scenario 1:** customers move 20 trillion to the CBDC in a week of rumours. The bank has only 15 and is 5 trillion short.
> **The bank must** borrow urgently or sell loans at a low price.
> **Scenario 2:** the state limits each person to 10 million VND of CBDC. The bank has 1 million customers.
> **Maximum outflow:** 10 million × 1 million people = 10 trillion, below 15. The bank can bear it.
> **Lesson:** one line of regulation on the holding limit matters more than the choice of technology.

That answers the opening question, and it is why many countries move slowly. Commercial banks are also trying a path of their own: **tokenised deposits**. These are still bank deposits, only recorded differently and programmable.

## 3. Secondary markets and exchanges

The secondary market is where people buy from and sell to each other.

| Criterion | Centralised exchange (CEX) | Decentralised exchange (DEX) |
| :--- | :--- | :--- |
| Who holds the assets | The exchange | The user |
| Pricing | Order book | Liquidity pool |
| Customer checks | Yes | Usually none |
| Biggest risk | The exchange fails or uses customers' money | Contract bugs, fake tokens |

The FTX exchange collapsed in November 2022 because it misused customers' money. Since then many exchanges have published **proof of reserves**. Read both sides: if an exchange boasts 900 million USD in assets but owes customers 1,000 million USD, coverage is only 90%. Publishing assets without liabilities proves nothing.

## 4. Primary markets: ICOs and venture capital

An **ICO** is a project selling new tokens directly to the public. Between 2017 and 2018 there were thousands of ICOs, and many projects had only an introductory paper before they vanished.

| Criterion | ICO | Venture capital (VC) |
| :--- | :--- | :--- |
| Who invests | The public, small amounts | Professional funds |
| What they get | Tokens, usually without company ownership | Shares, voting rights |
| Due diligence | Buyers do it themselves | The fund does it carefully, with contracts |
| Liquidity | Can sell early, volatile price | Wait for many years |

Work out the implied valuation: a project sells 20% of its tokens for 2 million USD, so all the tokens are valued at 2 divided by 20%, or **10 million USD**. Ask yourself: is a project without users worth 10 million USD?

Later forms add layers of control: selling through an exchange (IEO), or offering tokens that represent securities under securities law (STO).

> [!TIP] Vietnam perspective
> Resolution 05/2025/NQ-CP pilots a crypto asset market for 5 years from 09/09/2025. A market operator needs paid-in charter capital of at least **10,000 billion VND**. Trading and payment are in Vietnamese dong. As of 19/12/2026 the press reported five candidates under review and no licensed exchange yet. Six months after the first licence is granted, domestic investors who trade outside licensed operators may be penalised.
> Source: [LuatVietnam (in Vietnamese)](https://luatvietnam.vn/linh-vuc-khac/nghi-quyet-05-ve-tai-san-so-tong-hop-6-noi-dung-dang-chu-y-883-104054-article.html), [Bao Tin tuc, 12/2026 (in Vietnamese)](https://baotintuc.vn/thi-diem-san-tai-san-ma-hoa-dua-giao-dich-vao-khuon-kho-minh-bach-post1412352.html)`,"1vypdfny0r9":`> Question for this lesson: **settling securities instantly sounds great. Why do many brokers not want it?**

After this lesson you can put numbers on the benefits of blockchain in post-trade processing and supply chains, and state the conditions for success *(CLO1, CLO3, CLO4)*.

## 1. Clearing, settlement and post-trade processing

Buying shares has three steps. **Trade:** both sides agree on a price. **Clearing:** working out how much each side must pay and receive. **Settlement:** money and shares change hands.

The gap between trade and settlement creates risk: one side may default. A shared ledger allows **atomic settlement**: money and assets change hands at the same time, or nothing happens at all.

> [!EXAMPLE] Example 1: Faster is not always cheaper
> **A broker** buys 100 billion and sells 95 billion VND each day.
> **Settlement after 2 days, with netting:** it only needs to prepare the difference, 100 − 95 = 5 billion a day.
> **Instant settlement of each trade, without netting:** at times it must have up to 100 billion VND ready.
> **Cost of capital at 8% a year:** 5 billion costs 0.4 billion, while 100 billion costs 8 billion.
> **The benefit on the other side:** counterparty risk close to 0 and less margin.
> **A middle way:** net several times a day, then settle the difference atomically.

That answers the opening question: instant settlement loses the benefit of netting.

## 2. Trade finance and supply chains

An export shipment needs many documents: invoice, bill of lading, certificate of origin, quarantine papers, letter of credit. Paper travels more slowly than goods, and one spelling error can make a bank refuse payment.

> [!EXAMPLE] Example 2: A coffee shipment worth 2 billion VND
> **Today:** the exporter is paid after 60 days and borrows working capital at 10% a year.
> **Cost of capital:** 2,000 million × 10% × 60 divided by 365 = 32.9 million VND.
> **Digital documents on a shared ledger bring payment after 20 days:** 2,000 × 10% × 20 divided by 365 = 11 million VND.
> **Saving per shipment:** 21.9 million VND.
> **Platform fee of 5 million per shipment:** 16.9 million is left.
> **Condition:** the shipping line, customs and the banks of both countries all accept digital documents.

Remember TradeLens in Lesson 3.3. The calculation usually looks good, and the "condition" line decides success or failure.

**Traceability** has the same challenge. A blockchain keeps the history of the **QR code**, not the history of the **mango**. You also need tamper-proof labels, sensors, random checks and penalties for wrong entries.

## 3. Digital ID in the economy

Every time you open an account at a new place, you verify your identity from the start. If bank A signs a credential saying "verified", bank B can reuse it with your consent. For example, each verification costs 60 thousand VND and a customer opens 4 accounts. If the credential is reused for a fee of 10 thousand each time, the total cost falls from 240 to 90 thousand VND.

The hard question is liability: if bank A verifies wrongly and bank B is cheated, who pays? Technology does not answer in place of contracts and law.

## 4. DAOs from an economic angle

A DAO tries to cut **agency costs**, the loss when managers act for themselves instead of the owners. The treasury is public and spending needs a vote. But DAOs create new costs:

- **Decision costs:** if every small thing needs a vote, everyone gets tired.
- **Voting by money:** people rich in tokens decide for the users.
- **Buying votes:** borrowing tokens for one day to pass a proposal that drains the treasury.
- **Legal status:** without registration, members may be personally liable.

What works in practice: delegate votes to people with expertise, set up small teams with their own budgets, add a waiting period before execution, and form a legal entity to sign real-world contracts.

> [!WARNING] Common mistakes
> **Praising blockchain for speed.** Public networks are usually slower. The benefit is less reconciliation.
> **Confusing wholesale and retail CBDCs.** Only the retail kind reaches the public.
> **Counting benefits but forgetting the conditions.** State clearly who must agree.
> **Trusting proof of reserves that shows only assets.** Compare it with what is owed to customers.

## Practice and end-of-chapter check

1. Six companies, each pair spends 80 million VND a year on reconciliation. A shared ledger costs a base fee of 200 million plus 90 million per company. Which is better?
2. A shipment is worth 3 billion VND, the loan rate is 9%, and payment time falls from 50 to 15 days. How much is saved?
3. A project sells 15% of its tokens for 3 million USD. What is the implied valuation?

*Answers: (1) 15 pairs × 80 = 1,200 million, the shared ledger 200 + 540 = 740 million, so choose the shared ledger. (2) 3,000 × 9% × 35 divided by 365 = 25.9 million VND. (3) 3 divided by 15% is 20 million USD.*

---

### Open resources for further reading
- [MIT OpenCourseWare, Blockchain and Money](https://ocw.mit.edu/courses/15-s12-blockchain-and-money-fall-2018/), the sessions on payments, central banks and markets.
- [Atlantic Council, CBDC Tracker](https://www.atlanticcouncil.org/cbdctracker/).
- [NIST, Blockchain Technology Overview](https://csrc.nist.gov/pubs/ir/8202/final), the part on permissioned networks.`,"10tvujgh6h4":"What makes up the hard triangle of blockchain?","9ddjijavt2":"Decentralisation, security and scalability. Improving one often weakens another.","1qr4uu8ark4":"What does a layer 2 network do?","1oclyqmeaea":"It processes transactions in bulk outside, then writes a summary to the main network.","1zvxuhuhx1r":"Which two costs can blockchain lower, according to Catalini and Gans?","31b17t1en6":"The cost of verifying transactions and the cost of networking to build a marketplace.",atbir7j67s:ee,"2ae7m522fjh":"Wholesale is used between banks. Retail is held directly by the public.","22iqq8vwyxe":"How does clearing differ from settlement?","1384nq8jzom":"Clearing works out the difference each side must pay. Settlement is when money and assets change hands.","6d3367eeji":"What is atomic settlement?",bs485erwy4:ne,"1fn0ox5uycc":"How should you read an exchange's proof of reserves?",gkfi0mdsqf:te,gltiuh9cg3:oe,zrl23vcmf0:ae,"1n68aptqejm":"a permissioned network",gf76kije1h:se,rodxqvnwbf:ie,"1zo6cvhsxtw":"A permissioned network limits participants, which suits business consortia.",wa0ifyxuqx:re,"1w9huq9b5mo":"Pairwise reconciliation is 120 million cheaper",s532g6dnff:le,"2309zuxdzzx":"The shared ledger is 80 million cheaper",tlsjl4xz3u:he,"28uwuxw6auz":"4 × 3 divided by 2 = 6 pairs, costing 600 million. The shared ledger costs 200 + 320 = 520 million, which is 80 million cheaper.",sj1lbgbg44:ce,wrq9c7yona:de,"10qshqmnt1h":"To save blockchain storage",jiw0qomd53:ue,"456psfy7yv":"To raise the price of the CBDC","26qu3l5cgyt":"If deposits are withdrawn in a rush, banks run short of liquidity and must cut lending.",j6rj8kylwx:me,"1rqs9ajvc8g":"The user","22zwgnhkpdy":"The central bank","17bo5ehcnwn":"The exchange",i1io1mhcff:pe,"1pjbsn12c1x":"An exchange reports holding 720 million USD in assets while owing customers 800 million USD. Its coverage ratio is:","10uu6epagip":"720 divided by 800 is 90%. The exchange is 80 million USD short.","1qmsribol2d":"A shipment is worth 1,460 million VND and the loan rate is 10% a year. Being paid 30 days sooner saves about:",kqjczbf6n7:ye,"1f91sne6amo":"1.2 million VND",lbncbs3hk3:ge,"2ee74e12e74":"12 million VND","1ei6x9l044t":"1,460 × 10% × 30 divided by 365 = 12 million VND.","2a945939y7p":"What is the drawback of settling every trade instantly for a broker?","1zlw3l8pabl":"Counterparty risk rises",lliukt8jc2:fe,"1pf18bs32hz":"It loses the benefit of netting, so it must prepare more capital","8tdovw0931":"Shares lose their value","28po4chbyx7":"Netting lets a broker pay only the difference. Without it, there must be enough money for every purchase.",twiyhj47sp:we,"1vd5a10duzv":"take a snapshot of balances before the proposal date and add a waiting period before execution",asn1bmsonh:be,"1gmizzvgnnu":"let one person hold all the keys","5mf2eqo4q9":"vote quickly within one minute","18xymoe500w":"Balances are fixed earlier, so tokens borrowed late carry no votes. The waiting period lets the community react.",y55u4ie87v:ke,dup2wxishl:ve,"19vrt89e7sp":"Slides are clear with little text, visuals are easy to read and sources are fully cited.","25pyc523t8m":"Content of the presentation","2gm5k5gn21b":"The problem has figures, all six questions are answered, and three options are compared with clear assumptions.","1y3b4vu6k2s":"Technical support",yuob07ukar:Te,"256txn8i2wy":"Presentation skills","7per530qet":"Speaks clearly, coordinates smoothly and answers challenging questions.","1lnrvn2vdbi":"Time",npjeyocxsu:Ae,uvfce6s8ly:De,"2bo563ws15d":`> Question for this lesson: **everyone uses a token and then sells it the same day. Does that token need a high price?**

After this lesson you can value a token with clear assumptions and check a project's cash flow plan *(CLO1, CLO2, CLO3)*.

## 1. Why is valuation hard?

Shares have profits and bonds have interest. Many tokens create no cash flow at all. So ask: **where** does the value come from? Three common sources are demand to pay fees, a share of the fees, or only the expectation of reselling to someone later.

## 2. The equation of exchange

For a token used for payment within an ecosystem:

$$M \\times V = P \\times Q$$

Here $M$ is the total value of tokens needed in circulation, $V$ is how many times each token changes hands in a year, and $P \\times Q$ is the total value of transactions in the year.

> [!EXAMPLE] Example 1: Heavy use does not always mean a high price
> **Yearly transactions in the app:** 12 million USD. **Tokens in circulation:** 20 million.
> **Each token changes hands 6 times a year:** M = 12 divided by 6 = 2 million USD. Each token is worth 0.10 USD.
> **Users buy and spend at once, 24 times a year:** M = 0.5 million USD. Each token is worth 0.025 USD.
> **Conclusion:** with the same transactions, a velocity 4 times higher leaves a quarter of the value.
> **Projects often** add reasons to hold: locking tokens for benefits, voting, lower fees.

That answers the opening question: the faster a token circulates, the less it needs a high price.

If the level of 0.10 USD is only reached after 3 years, **discount** it to today. With a required return of 40% a year because of high risk: 0.10 divided by 1.4 to the power of 3, or 0.10 divided by 2.744, is about **0.036 USD**.

## 3. Other methods and the trap

- **Fee flows:** if the token receives a share of fees, value it like a share: yearly fees received, growth rate, discount rate.
- **Comparison:** divide market cap by the fee revenue of similar projects. Remember to use FDV too.
- **Network effects:** value grows with the number of real users. Beware of fake accounts.

**The biggest trap** is choosing assumptions to get the number you want. Always make three scenarios and state which assumption matters most. Valuation is a way to **think with discipline**, not advice to buy or sell.

## 4. Proving cash flow when crowdfunding

Contributors need to know where the money goes and how long it lasts. The number of months a project can survive is its **runway**.

> [!EXAMPLE] Example 2: How long will the project's treasury last?
> **It raises** 3,000 million VND. **It spends each month** 180 million. **Runway:** 16.7 months.
> **The project keeps half the treasury in its own token.** The token price falls by 80%.
> **What is left:** 1,500 of stable money + 300 of tokens = 1,800 million. The runway is 10 months.
> **With revenue of 60 million a month:** net spending is 120 million and the runway is 15 months.
> **Lesson:** a token you issued yourself is not cash. Its price falls just when you need money most.

A decent project's **cash flow evidence** includes:

1. A budget by milestone: each item tied to a result that can be checked.
2. A public treasury address that needs several signatures to spend.
3. Quarterly reports: plan, actual, reasons for differences, transaction IDs to check.
4. Refund conditions if a milestone is missed.
5. Off-chain liabilities: salaries, tax, contracts, the things a blockchain does not show.

Point 5 is often forgotten. The on-chain ledger is transparent about **money in and out**, but it does not show debts that were never recorded.`,"17kj9kh5k3r":`> Question for this lesson: **a project promises 2% a day and boasts of a smart contract. How long do you need to know it is a scam?**

After this lesson you can write a legal due diligence list for a blockchain project and know what to prepare when you start a business *(CLO1, CLO2, CLO5)*.

## 1. The legal framework

A project must answer at least five questions: what type of asset is this under the law, who may buy it, who may provide services, how is it taxed, and which country's law applies when buyers are in many places.

> [!TIP] Vietnam perspective
> The Law on Digital Technology Industry divides **digital assets** into virtual assets, crypto assets and others. During the pilot under Resolution 05/2025/NQ-CP, an issuer of crypto assets must be a **Vietnamese company**, back the asset with **real assets**, publish a prospectus at least **15 days** before the offering, and offer it only to **foreign investors**. So a group of students may **not** sell a token to the public on their own. Under Circular 32/2026/TT-BTC, individuals who transfer through a licensed provider pay **0.1%** tax on the value of each transfer.
> Source: [LuatVietnam, Resolution 05 (in Vietnamese)](https://luatvietnam.vn/linh-vuc-khac/nghi-quyet-05-ve-tai-san-so-tong-hop-6-noi-dung-dang-chu-y-883-104054-article.html), [LuatVietnam, Circular 32 (in Vietnamese)](https://luatvietnam.vn/thue/thong-tu-32-2026-tt-btc-huong-dan-thue-gtgt-thue-tndn-thue-tncn-cho-tai-san-ma-hoa-430176-d1.html)

> [!EXAMPLE] Example 1: Tax on a gain and on a loss
> **An individual** transfers 200 million VND through a licensed provider: tax is 200 million × 0.1% = 200 thousand VND.
> **Even if they made a loss,** the tax is still 200 thousand, because it is based on the transfer value.
> **A domestic company** buys for 700 million, sells for 900 million, with related costs of 20 million.
> **Taxable income:** 900 − 700 − 20 = 180 million. Tax at 20% is 36 million VND.
> **If the company makes a loss** on this deal, there is no income from it to tax.

## 2. Company issues

- **Legal entity:** who signs the lease, pays salaries and can be sued? Without an entity, the founders are liable.
- **Founders' agreement:** how shares and tokens are split, the unlock schedule, what happens when someone leaves.
- **Control:** who holds the admin keys? Use a multi-signature wallet, for example 3 out of 5 people.
- **Separation:** company money, community money and personal money must be in three places.

## 3. Intellectual property and smart contracts

Public code does not mean anyone may use it freely. Read the **licence**: MIT allows wide use, while some licences oblige you to open your own code. Names and logos need a search and a **trademark** registration. For an NFT, state clearly what the buyer may do with the work.

A smart contract enforces only what **can be written as code**. Terms such as "reasonable quality" or "good faith" need a legal document alongside. State which one prevails when code and text conflict, and who settles disputes.

## 4. Privacy, security and cybersecurity

Since 01/01/2026 the Personal Data Protection Law has given people the right to consent, correct and request deletion of their data. So do not write personal data on-chain.

On security: hire an independent code auditor, pay bounties for bugs, add a pause button, and try it on a test network first. An audit lowers risk but does not remove it. Most users lose money through **scams that trick them into signing** and **leaked recovery phrases**, not because an algorithm was broken.

## 5. Legal due diligence and spotting scams

> [!EXAMPLE] Example 2: 2% interest a day
> **The calculation:** 1.02 to the power of 365 is about 1,377. One million VND would become 1.38 billion after a year.
> **Comparison:** no legal business can sustain that.
> **The likely source of money:** the people who join later. That is a Ponzi scheme.
> **Time to conclude:** about one minute with a pocket calculator.

**A due diligence list** before working with a project:

1. Can you look up the legal entity, its representative and its licences?
2. Does the team have real names and a work history you can verify?
3. Is the code public and audited? Have the bugs been fixed?
4. Who can issue more, pause the system or withdraw the treasury?
5. Do the allocation and unlock schedule match the on-chain data?
6. Are there promised returns, multi-level referral rewards or time pressure?

## 6. What a founder needs

Start from **the customer's problem**, not from a token. Try the solution without a token first. If people still use it, only then ask whether a token would make the product better.

The minimum kit: one person who understands customers, one who understands code, a lawyer to ask, cash for 12 months, and the habit of relearning. The technical knowledge in this course will be out of date in a few years. The way of asking questions will not.

> [!WARNING] Common mistakes
> **Recording crypto assets as cash or cash equivalents.** Under IFRS they are not.
> **Looking only at circulating market cap.** Calculate FDV and check the unlock schedule too.
> **Valuing without stating assumptions.** If the marker cannot check it, you lose the points.
> **Trusting an "audited" label.** Read the report: what scope, which version, which bugs remain.

## Practice and end-of-chapter check

1. Total supply 200 million tokens, 40 million in circulation, price 0.05 USD. Calculate the market cap and FDV.
2. Yearly transactions 30 million USD, velocity 10, 50 million tokens in circulation. What is each token worth?
3. A treasury of 2,400 million VND, spending 250 million and earning 50 million a month. How long is the runway?

*Answers: (1) Market cap 2 million USD, FDV 10 million USD. (2) M = 3 million USD, each token 0.06 USD. (3) 2,400 divided by 200 is 12 months.*

---

### Open resources for further reading
- [IFRS Interpretations Committee, Holdings of Cryptocurrencies](https://www.ifrs.org/content/dam/ifrs/supporting-implementation/agenda-decisions/2019/holdings-of-cryptocurrencies-june-2019.pdf).
- [Law on Digital Technology Industry 71/2025/QH15 (in Vietnamese)](https://thuvienphapluat.vn/van-ban/Cong-nghe-thong-tin/Luat-Cong-nghiep-cong-nghe-so-2025-so-71-2025-QH15-621341.aspx).
- [MIT OpenCourseWare, Blockchain and Money](https://ocw.mit.edu/courses/15-s12-blockchain-and-money-fall-2018/).`,"2bm78d98geb":"Under IFRS, how is a crypto asset held long term recorded?","62dchm4j4q":"As an intangible asset under IAS 38. If held for sale in the ordinary course of business, it is inventory under IAS 2.",y6k8kpbnus:xe,"241w1dc5cls":"Fully diluted valuation: price times total supply, including tokens not yet unlocked.","1dahikhv0rd":"How do a cliff and vesting differ?","2ejb51igrs":"A cliff is the period of full lock-up. Vesting is the gradual release that follows.","2g1u6x4cdmg":"If token velocity rises, what happens to the value needed?",uvb4sklwhx:Ce,"1k8m36gmjd5":"What is runway?","29hrpzlossz":"The number of months a project can keep going: the current treasury divided by net monthly spending.",b1kvvhcmwi:Se,"6hsqpvegxh":"Usually not. A token rarely carries company ownership or a share of assets on liquidation.","2elvyzcd88g":"What is a multi-signature wallet for?",vwuisk7h7b:Ee,"1bzla1i9wo6":"Under the 2019 conclusion of the IFRS Interpretations Committee, Bitcoin held long term is recorded as:",dccf95ck2x:Ie,"12cw6er7m7g":"a financial asset","1k69wzkp7ac":"an intangible asset",nw0gqln2eu:je,ukjt196vbh:qe,"69fhznyage":"A company buys a crypto asset for 800 million under the cost model. It is worth 500 million at the end of year 1 and 950 million at the end of year 2. The books at the end of year 2 show:",py5rss8ycl:Le,"1xzasjgwoog":"950 million VND",gggofpnibs:We,"1mc1kzba9q2":"650 million VND",xp1pjc6tab:Oe,"1b1iriiks7w":"The period when tokens are fully locked before gradual release is called:",jy2oemlr4t:Ne,"1fj9uk4ce92":"Vesting, the gradual release, comes after the cliff.",bcsij9055b:ze,"1god9oek4ni":"2 times",ifpfnjvn8r:Pe,"18upsoi6txf":"20 times","14d64zu7ezx":"50 times",xcume1ufml:Ve,"1z8wa12868g":"Transactions in an app reach 40 million USD a year, each token changes hands 8 times and 25 million tokens circulate. The estimated value of each token is:","1ezj04ew0v1":"M = 40 divided by 8 = 5 million USD. Divided by 25 million tokens it is 0.20 USD.",oaal34c1j9:Be,"1upavoa8m":"Because tokens have no price","1gtc94azw9n":"Because shareholders cannot vote","2cgu5zpn20c":"Because tokens are always illegal","3e2n83p43o":"Because tokens usually carry no ownership of the company","1wwlhr9g79j":"A token holder's rights depend on the terms and the code. When a company is liquidated, they usually receive no assets.","1npqv1azovd":"Your group has a good app and plans to sell a token to friends to raise money. What should you do first?","2doxgl83oyv":"sell quickly before the law changes",q2qmccj2x9:He,tpsg1ei43:Me,"1czzgonj8g8":"ask a celebrity to promote it","1ruzw0idafe":"In Vietnam, offering crypto assets is subject to strict conditions. A new name does not change the nature.","2c8x04rt9rq":"Which sign shows most clearly that a project may be a scam?","1kqzuo7dy48":"A guaranteed daily return and rewards for bringing in new people","1c2usin4ega":"Public source code",fzuedgd04c:Ue,"86c76mr5i1":"Risks disclosed in its documents","11ht5uq2jea":"Very high fixed returns and multi-level referral rewards are typical signs of a Ponzi scheme.","23547ccebeg":`> Question for this lesson: **why does every wallet and exchange understand the token you just wrote, although they have never met you?**

After this lesson you can create an ERC-20 token in the Remix virtual machine and explain every line of code *(CLO1, CLO3, CLO4)*.

## 1. Safety rules for this chapter

1. Use only the **Remix VM** (a virtual machine in the browser) or the **Sepolia test network**. Money there has no value.
2. If you use a wallet, create a **new wallet only for study**. Do not use a wallet that holds assets.
3. Never give your recovery phrase or private key to anyone, not even your lecturer.
4. Do not sell tokens or give them away with promises of value. All content must say "test token, no value".

## 2. What is a token standard?

**ERC-20** is a shared convention for fungible tokens on Ethereum. Any contract with all these functions works with every wallet:

| Function | What it does |
| :--- | :--- |
| \`totalSupply()\` | Returns the total supply |
| \`balanceOf(address)\` | Returns the balance of an address |
| \`transfer(to, amount)\` | Sends your own tokens |
| \`approve(spender, amount)\` | Lets another address spend up to a limit for you |
| \`allowance(owner, spender)\` | Shows the limit that is left |
| \`transferFrom(from, to, amount)\` | Sends on someone's behalf within the limit |

That answers the opening question: they understand the **standard** and do not need to understand you. **ERC-721** is the standard for NFTs, where each token has its own ID.

A blockchain has no decimals. ERC-20 usually uses **18 decimal places**: 1 token is stored as 1 followed by 18 zeros. Forgetting this is the most common beginner's error.

## 3. Writing the token

We use **OpenZeppelin**, a carefully reviewed and widely used code library. Writing everything from scratch only raises the risk of bugs.

\`\`\`solidity
// SPDX-License-Identifier: MIT
pragma solidity ^0.8.20;

import {ERC20} from "@openzeppelin/contracts/token/ERC20/ERC20.sol";
import {Ownable} from "@openzeppelin/contracts/access/Ownable.sol";

contract LopHocToken is ERC20, Ownable {
    uint256 public constant TRAN = 1_000_000 * 10 ** 18;

    constructor() ERC20("Lop Hoc Token", "LHT") Ownable(msg.sender) {
        _mint(msg.sender, 100_000 * 10 ** 18);
    }

    function phatHanh(address den, uint256 soLuong) external onlyOwner {
        require(totalSupply() + soLuong <= TRAN, "Vuot tran");
        _mint(den, soLuong);
    }
}
\`\`\`

**Reading each part** (the names are Vietnamese without accents: LopHoc means class, TRAN means cap, phatHanh means issue):

- \`is ERC20, Ownable\`: inherits the standard functions and the idea of an owner.
- \`TRAN\`: a total supply cap of 1 million tokens that no one can change.
- \`constructor\`: runs once at deployment, sets the name and symbol, and creates 100,000 tokens for the deployer.
- \`phatHanh\`: creates more tokens. \`onlyOwner\` blocks strangers and \`require\` blocks going over the cap.

## 4. Deploying on Remix, step by step

1. Open \`remix.ethereum.org\`, create the file \`LopHocToken.sol\` and paste the code.
2. Go to the **Solidity Compiler** tab, choose version **0.8.30** and click Compile.
3. Go to the **Deploy & Run** tab and choose the **Remix VM** environment. You get ready-made test accounts, each with 100 fake ETH.
4. Choose the contract \`LopHocToken\` and click Deploy.
5. Call \`totalSupply\` and compare it with the result in Example 1.

**Mind the version:** Solidity 0.9.0 came out in December 2026. The line \`pragma ^0.8.20\` accepts only 0.8 versions, so if Remix picks 0.9 by itself the code shows an error. Switch back to 0.8.30.

> [!EXAMPLE] Example 1: Reading the number the contract returns
> **\`totalSupply\` returns:** 100000000000000000000000, which is 1 followed by 23 zeros.
> **Divide by 1 followed by 18 zeros:** you get 1 followed by 5 zeros, or 100,000 tokens.
> **To send 25 tokens,** you must enter 25 followed by 18 zeros.
> **If you enter only 25:** you send 0.000000000000000025 tokens. The transaction still succeeds, so it is hard to notice.

> [!EXAMPLE] Example 2: Trying to break the supply cap
> **There are already** 100,000 tokens. **The cap** is 1,000,000.
> **A stranger calls \`phatHanh\`:** rejected, because they are not the owner.
> **The owner issues 900,000:** success. Total supply is exactly 1,000,000.
> **The owner issues 1 more smallest unit:** rejected with the message \`Vuot tran\` (over the cap).
> **Why test this:** check the cases that **must fail**, not only the ones that succeed.

Ask yourself: who holds the \`onlyOwner\` right? If that person's key leaks, a thief can issue tokens up to the cap. Real projects hand this right to a multi-signature wallet.`,c8fy76dz4y:Re,"1ipebscrncy":`> Question for this lesson: **how can your group's token video be attractive without costing anyone money?**

After this lesson you can publish your product on a test network and create honest digital content on web3 platforms *(CLO3, CLO4, CLO5)*.

## 1. From a virtual machine to a test network

The Remix VM loses its data when the page reloads. **Sepolia** is the recommended test network for Ethereum applications. There, other people can see your contract.

1. Create a new wallet only for study and switch it to the Sepolia network. The chain ID is **11155111**.
2. Get test ETH from a **faucet**, a site that gives it out free. Do not pay real money for test ETH.
3. In Remix, choose the **Injected Provider** environment to connect the wallet.
4. Check the chain ID again before signing. This is the most important step.
5. Deploy, save the contract address, open a Sepolia block explorer and **verify the source code**.

This step is **optional**. A group that uses only the Remix VM can still get full marks, as long as it has screenshots and a test table.

> [!EXAMPLE] Example 1: Reading a transaction on a block explorer
> **Status:** Success means it worked. With Fail you still pay the gas fee.
> **From and To:** your wallet and the address of the contract you called.
> **Gas used** 52,000, **price** 2 gwei. Fee: 52,000 × 2 = 104,000 gwei = 0.000104 test ETH.
> **Tokens transferred:** 10 LHT from the contract \`DiemDanh\` to your wallet.
> **Anyone can check** these four lines. That is stronger evidence than a screenshot.

## 2. Digital content on web3 platforms

**Web3** is a name for online services where users keep ownership through a wallet: posts, images, community membership. Your group will create a set of content to present the test token:

- **An introduction page** that answers: what it is for, for whom, how it works, what its limits are.
- **A video of 60 to 90 seconds** recording real actions on screen.
- **An illustration** made by the group or clearly licensed. You can create a test NFT from it on Sepolia.
- **An information table:** total supply, allocation, who holds the right to issue, contract address.

> [!EXAMPLE] Example 2: Fixing an introduction
> **First version:** "LHT, the coin of the future! Buy early before it rises 100 times!"
> **Three errors:** calling a token a coin, pressing people to buy, promising profit without grounds.
> **Fixed version:** "LHT is a test token for our class, running on Sepolia, with no value. You check in and the contract sends 10 LHT. Total supply is at most 1 million. The source code is public for you to read and comment on."
> **Still attractive,** because viewers see something that works and are invited to join in.
> **No one loses money,** because there is nothing to buy.

> [!TIP] Vietnam perspective
> Promoting crypto assets is no joke. Decree 284/2026/ND-CP took effect on 01/09/2026. According to a law firm's analysis, providing or advertising crypto asset services without a licence can draw a fine of **180 to 200 million VND** for organisations. The maximum fine for individuals is 100 million VND. So the group's content presents only **the lesson and the test product**, invites no purchase and links to no exchange.
> Source: [NCA, the crypto asset market in Vietnam (in Vietnamese)](https://ncavn.com/thi-truong-tai-san-ma-hoa-viet-nam-luat-da-co-thi-truong-van-cho/)

## 3. From an assignment to a start-up idea

Before you call the group's product a "project", pass through four gates:

1. **The need gate:** at least 10 people outside the group say they have this problem.
2. **The blockchain gate:** all six questions in Lesson 3.3 are answered.
3. **The legal gate:** the due diligence list in Lesson 5.3 has no red flags.
4. **The money gate:** you know who pays, how much, and how many months the fund lasts.

Most ideas stop at gate 2, and that is a **good** result. You have just saved many months of work. A good product that needs no blockchain is still a good product.

## 4. Keep learning when technology changes every year

In 2026 alone the Solidity compiler reached version 0.9 and many new rules took effect. Build a small habit:

- **Every month** read one original source: official documentation, a legal text, a report with a stated method.
- **Every quarter** redo one exercise with the newest version of the tools.
- **Every year** rewrite one page: what did I once believe that I now see is wrong?

> [!WARNING] Common mistakes
> **Forgetting the 18 decimal places.** Send 10 without the extra zeros and the recipient gets almost nothing.
> **Deploying to the main network by mistake.** Check the chain ID before every signature.
> **Testing only the successful cases.** The test table must include cases that are rejected.
> **Pasting a private key into code or screenshots.** Anyone who sees it can take the wallet.

## Practice and end-of-chapter check

1. Which parameters does \`transfer\` need to send 7 LHT?
2. A fund has 1,500 LHT and each wallet gets 10 LHT. The class has 160 people. How many LHT are missing?
3. Rewrite the sentence: "Join now before you miss out, this token will definitely be listed!"

*Answers: (1) The recipient's address and the number 7 followed by 18 zeros. (2) It needs 1,600, so 100 LHT are missing. (3) Suggestion: "This is a test token with no value and it is not listed anywhere. You can try it at this contract address."*

---

### Open resources for further reading
- [OpenZeppelin, the ERC-20 guide](https://docs.openzeppelin.com/contracts/5.x/erc20) and [access control](https://docs.openzeppelin.com/contracts/5.x/access-control).
- [Remix, creating and deploying a contract](https://remix-ide.readthedocs.io/en/latest/create_deploy.html).
- [Solidity, introduction to smart contracts](https://docs.soliditylang.org/en/latest/introduction-to-smart-contracts.html).
- [ethereum.org, the test networks](https://ethereum.org/en/developers/docs/networks/).`,"21lfpg5nv3q":"What is ERC-20?",x8sh7m8vjw:Fe,igiqc2jmz4:Xe,flrk4yj5vr:Ge,"1h6866kibt6":"What does onlyOwner do?","2e9hfi3dz9c":"It lets only the contract's owner call that function. Anyone else is rejected.","1w8t04muksc":"What is the rule against re-entrancy attacks?","1hdnc019ene":"Check the conditions, record the change, then call the outside contract.",c8cr3mf73n:Qe,"1cipfs15cv3":"The Remix VM runs in the browser and is lost on reload. Sepolia is a public test network that others can see.","31708ozx15":"Why is once per wallet not the same as once per person?",k2vvyk2bav:$e,"1k7dntldpos":"What must content about a test token always state?","12ht26clqfr":"That it is a test token with no value, with no invitation to buy and no promise of profit.","22ldoikwjwn":"The common standard for fungible tokens on Ethereum is:",tgvmmghuct:Ye,"1ou3xugicej":"A contract returns a balance of 5000000000000000000, which is 5 followed by 18 zeros. The token uses 18 decimal places. The real balance is:","10tnz03h7k0":"Divide by 1 followed by 18 zeros and you get 5.","1epkousr0he":"The supply cap is 1,000,000 tokens and 640,000 have been issued. An order to issue another 400,000 will:","1fqphaog2lv":"succeed, with a total supply of 1,040,000","19h3wrdon9g":"succeed in part, creating only 360,000","1dovpz1x2wq":"make the contract delete itself","1q57l1mddm3":"be rejected in full because it exceeds the cap","2585lcass4r":"640,000 + 400,000 exceeds the cap. The require statement makes the whole transaction fail, with no partial creation.","7mqvlfw4v6":'Why should a contract record "claimed" before it sends tokens?',"1dwhybcw0fs":"To save the naming fee",mnny5nd09a:_e,"1ee0eqomzz0":"To make the token price rise",ik4ktwkhn9:Ke,"1n6g09gbn49":"If the record comes later, a malicious contract can call again before the books are updated.","1nofae8maz6":"A contract lets each wallet claim a reward once. The biggest design loophole is:",h12xyz8873:Ze,"2at6cfccqky":"the token has 18 decimal places","1e7wop71xm7":"one person can create many wallets",vk2gx5ndgx:Je,"1ktif5g4912":"The contract recognises addresses, not people. That is a Sybil attack.","1r4o8seagpo":"A reward fund has 750 LHT and each wallet gets 15 LHT. 46 wallets have already claimed. How many more wallets can it pay?","1cggjfxaw5c":"750 divided by 15 is 50 wallets. Minus 46 leaves 4.","14kox6qv9b3":"Which sentence is suitable for presenting your group's token?","1or42x6tt6i":"Buy early, the price will rise 10 times","30ucy63oan":"Money back guaranteed if you lose","6efs5zdui2":"Today only, limited quantity","1988qs9oqbj":"A test token on Sepolia with no value; please try it and give feedback","1ma0ynehgev":"Honest content says what the product is and what its limits are, and does not invite purchases.",nme47tl2y8:en,"6cjehtkbud":"Choose the right compiler version",r74il9q2up:nn,rtmo4qaj0h:tn,"1n945gjly6h":"Check the chain ID before signing","1d7akrlidls":"Whoever has the recovery phrase controls the whole wallet.",ie9twh55ra:on,"28y743q2f97":"Participation","1i46qokhcjv":"Every member takes part fully and on time, with clear tasks recorded in the group log.","1d0hcxhkx4y":"Discussion skills",hrh9r7aaa6:an,"2ag95i9x45b":"Quality of contributions",tkg0f37n4j:sn,"1oghgpnpye9":`> **AI use level: AI-1 (AI-assisted).** You may use AI for suggestions, style editing and finding errors. The content and reasoning must be your own. At the end of your submission, state which tool you used, what you used it for, and what you verified and changed.

## Requirements

Each person writes an essay of 2,500 to 3,500 words *(CLO1, CLO2, CLO3, CLO4, CLO5)*. Choose **one** of three topics:

1. **Business:** should a Vietnamese company issue a token representing real assets during the pilot period?
2. **Policy:** how should Vietnam design a central bank digital currency without harming commercial banks?
3. **Governance:** how far should a community organisation run as a DAO?

**Suggested structure:**

1. **Introduction:** the question, why it matters, your short answer.
2. **Foundations:** the concepts and mechanisms needed, explained in your own words.
3. **Analysis:** at least one calculation with assumptions, one real case and one legal rule still in force.
4. **Counter-argument:** the strongest argument against your view and how you answer it.
5. **Conclusion:** recommendation, conditions, what you do not know yet and will go on to learn.

Use at least 8 sources, including 3 academic articles or books. Cite in APA 7. Open each source to be sure that it exists and says what you write.

**How to submit:** paste the link to the document (viewing allowed) and a summary of 200 words.`,"1u32ytstan":"Structure","1ct4d8799jn":"Has an introduction, foundations, analysis, counter-argument and conclusion, balanced and logically linked.","1pszwr2glrg":"Content of the parts",tplgh12zha:rn,"1kz64dorml4":"Reasoning","1b6mgo31ar1":"Claims rest on evidence and the strongest counter-argument is answered.","25ichzbc2kt":"Conclusion","24ghxr7g7f0":"A specific recommendation, with conditions and the limits of the essay.","1ncqwive12a":"Form","189rayrjexe":"Clear style, correct APA 7 citations, sources that exist and few formatting errors.","255yy389k34":"The fingerprint of a blockchain block is created by:",l4xmq2mjqo:ln,"28wa12y2gqz":"a hash function","1q6yzv3a91y":"an email address","2fwf3zlry1t":"a domain name","97a54eudgn":"A hash function turns the content of a block into a string of fixed length.",asmlwbtvc9:hn,k2u6v7qwl9:cn,"2emsfgk73bt":"What did Ethereum's move from PoW to PoS mainly change?",pad0pc8aca:dn,"2fjpvxqgyn7":"Every transaction became free","1wl1pyzjmnt":"Smart contracts no longer run","1uh5urximts":"Users' balances were erased","680spd3ov3":"PoS replaces miners with validators who lock money. Electricity use fell sharply.","10pl21k2h8z":"A transaction uses 80,000 gas, base fee 4 gwei, priority 1 gwei. The fee is:","1cs624ryfv2":"A rain insurance contract pays out wrongly although the code has no bug. The most likely cause is:","1lt25nlvdlg":"the hardware wallet ran out of battery",lds9ms1n0p:un,"3rbp29aesg":"the block is too small","21uw1zx1jv6":"the token has too many decimal places","1fr1vm0l7te":"The contract trusts the data it is given. Wrong data gives a wrong result.","266jbnafmuy":"In a DAO, five wallets hold 60% of the votes usually cast. Which measure reduces concentration and is hardest to get around?","1dv9to5jeiv":"Rename the DAO",et5mn83bfv:mn,"1g9s2gnij79":"Quadratic voting with proof that each person has one identity",mhf3dl0x1l:pn,"1dzsa145p1t":"Without identity checks, a large wallet can split into many small ones to gain votes.","2g80oqvgjb8":"When are digital signatures enough, with no need for a blockchain?","1gnkis6b8ps":"When a trusted party issues a document and the recipient only needs to check whether it is genuine","228d1cl8q25":"When parties who do not trust each other write to the same ledger","1y7cj39uosc":"When strangers need to transfer digital assets",bco8mvklc2:yn,"22st41d57y9":"A digital signature proves origin and integrity. A blockchain helps when many parties write together.","1wihwjt03ga":"Seven companies, each pair spends 50 million VND on reconciliation. A shared ledger costs a base fee of 300 million plus 60 million per company. The yearly saving is:","1vhhqr3grd2":"1,050 million VND",ekjqvgk9mc:gn,"1af4d41yb7f":"Nothing",g5j247375s:fn,"1bdyx5sqkyi":"21 pairs × 50 = 1,050 million. The shared ledger costs 300 + 420 = 720 million. The difference is 330 million.",bwjiliswgy:wn,o3i34la5of:bn,"1smj9nvzwgg":"a wholesale CBDC","95y9fu1ivo":"an algorithmic stablecoin","12ko58hwoik":"a governance token",gccot8ztvj:kn,"4uz5wobqdw":"The main lesson from TradeLens is:",znwnjw6lpx:vn,pkk23anbo2:Tn,"1d2dqvfwvj2":"working technology is not enough; the parties in the industry must take part together","10sytxn908a":"a blockchain cannot record a bill of lading","1tgtc3frj7n":"The two owners said it had not won the cooperation of the whole industry and was not commercially viable.","708ll4y6pp":"A token has a total supply of 80 million, 20 million in circulation and a price of 0.25 USD. Its FDV is:","13ieap6hym3":"20 million USD",itq6jjzlhc:An,"1fxj4koojfe":"25 million USD","2eei8ihkjas":"80 million USD","1auss2hldek":"FDV = 80 million × 0.25 = 20 million USD. The circulating market cap is only 5 million USD.","2gfvjm9a2lx":"A project's treasury has 1,800 million VND; it spends 210 million and earns 60 million a month. The runway is:","8548dlpt0k":"8.6 months",j8mr0b95ql:Dn,xubi4qvf93:xn,"1mtvm9qw2n":"12 months","1heyhkaisek":"Net spending is 150 million a month. 1,800 divided by 150 is 12 months.","1nmnh8drrel":"During the pilot in Vietnam, newly issued crypto assets may be offered to:","1b2g0fr6oxv":"all students","576nygiag8":"foreign investors","1rlv0tgr6yr":"people with a social media account","197p1t2jc7w":"people over 60","18u90dxo623":"Resolution 05/2025/NQ-CP allows offering and issuing only to foreign investors.",f4m8dsz4rh:Cn,"13d57560pd3":"increase the total supply","1ocyx310eql":"delete old transactions","1nfmr64gdn3":"reduce the risk that one leaked key means losing all control","1qazks80f2b":"make transactions gas-free","10fhig11fw9":"Several people must sign before an admin command runs.","20jrvp8x86l":'Someone you know invites you to put in 5 million VND, promising 1% a day thanks to a "blockchain robot". You should:',"1wj5a2h43ua":"refuse, explain the compound interest calculation and advise them to check the legal entity and licence","1empc65z9v8":"put in a little to see",zzkyyg1ui3:Sn,"6rzp3hriyd":"believe it because there is a smart contract","1d507ezuqbm":"1% a day is about 38 times after a year. No legal activity can guarantee that.","1kx63dboy2n":"A new version of the programming tool you learned last year makes your old code show errors. The response that shows lifelong learning is to:",jrx50fmuc8:En,"1wjjhnruwp":"turn off all error messages","7dzg6pt45y":"copy code from the internet without reading it","1kxsbi5yjij":"read the release notes, pin the old version so it runs, then plan an update","2gebm7xhsq3":"Reading original sources, keeping the system stable and updating with a plan are lasting habits.",r4mc3dyye2:In,"9l4zr0bqbf":"The course has 6 chapters and follows syllabus 079782, with figures and law updated to 12/2026. You do not need to know programming and no step needs real money. Start with the 7-week study guide, then go to Chapter 1. You can ask questions in the Q&A section of each lesson."};export{o as a0jqd0f9ak,L as aileb5s4m9,hn as asmlwbtvc9,be as asn1bmsonh,ee as atbir7j67s,Se as b1kvvhcmwi,yn as bco8mvklc2,ze as bcsij9055b,ne as bs485erwy4,wn as bwjiliswgy,Qe as c8cr3mf73n,Re as c8fy76dz4y,Ie as dccf95ck2x,jn as default,s as dkk5o8hzwg,ve as dup2wxishl,k as edx4upps8b,V as ehuob35h26,gn as ekjqvgk9mc,mn as et5mn83bfv,b as euc17y2n92,O as euucw83e7n,U as ez9r1mixql,Cn as f4m8dsz4rh,$ as f5lykafwsw,Ge as flrk4yj5vr,i as fp3vwtph45,M as fqg7yz01lr,w as fvvnbzpmie,Ue as fzuedgd04c,fn as g5j247375s,kn as gccot8ztvj,se as gf76kije1h,We as gggofpnibs,te as gkfi0mdsqf,oe as gltiuh9cg3,Ze as h12xyz8873,R as hbqsi1od1p,an as hrh9r7aaa6,pe as i1io1mhcff,on as ie9twh55ra,Pe as ifpfnjvn8r,Xe as igiqc2jmz4,Ke as ik4ktwkhn9,An as itq6jjzlhc,me as j6rj8kylwx,Dn as j8mr0b95ql,j as jep1kgst9t,ue as jiw0qomd53,a as jlsdmkl2wg,En as jrx50fmuc8,Ne as jy2oemlr4t,cn as k2u6v7qwl9,$e as k2vvyk2bav,l as k5zv2492b0,B as kpsqlj3yt1,ye as kqjczbf6n7,_ as l0vs4sxsuf,v as l1o9su8z5x,ln as l4xmq2mjqo,ge as lbncbs3hk3,un as lds9ms1n0p,f as ljiplev4rj,fe as lliukt8jc2,T as maezqajzlg,g as maz26gwep8,pn as mhf3dl0x1l,_e as mnny5nd09a,W as nkglppjhlf,en as nme47tl2y8,Ae as npjeyocxsu,je as nw0gqln2eu,bn as o3i34la5of,q as o840iwcdjx,Be as oaal34c1j9,e as odywjn66rf,h as ooge1tos5z,K as oy0dutcafr,z as p8rgpgspoj,dn as pad0pc8aca,S as pia2pa8p8a,Tn as pkk23anbo2,Le as py5rss8ycl,d as pz5qf10mjy,He as q2qmccj2x9,m as q8dj4v2nzl,H as qas5x4y6ou,In as r4mc3dyye2,nn as r74il9q2up,ie as rodxqvnwbf,Y as rs955lchzv,tn as rtmo4qaj0h,le as s532g6dnff,F as seezqicz56,ce as sj1lbgbg44,Ye as tgvmmghuct,sn as tkg0f37n4j,he as tlsjl4xz3u,rn as tplgh12zha,Me as tpsg1ei43,P as tqirmz9jti,we as twiyhj47sp,J as uixe9fs3f4,qe as ukjt196vbh,Ce as uvb4sklwhx,De as uvfce6s8ly,Je as vk2gx5ndgx,D as vnziwolawd,E as vsnjg2lftg,G as vt152o40tl,Ee as vwuisk7h7b,p as w4qr00o4wq,re as wa0ifyxuqx,r as wc3xe6iiyv,C as wjmj9velrl,I as wpb545w2ew,de as wrq9c7yona,y as wtjy5wgavw,N as wy489dhkb2,Fe as x8sh7m8vjw,Ve as xcume1ufml,u as xiu1extk8g,Oe as xp1pjc6tab,xn as xubi4qvf93,x as xuwyidwwwf,ke as y55u4ie87v,xe as y6k8kpbnus,n as y8jcndcv5l,X as yo2zgl8676,Te as yuob07ukar,Q as yw4ni7jeoh,Z as yyrk8y93ai,A as z2jkc1yfhw,t as zgqpts50ia,vn as znwnjw6lpx,c as zr772egx63,ae as zrl23vcmf0,Sn as zzkyyg1ui3};
