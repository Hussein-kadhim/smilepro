# Testrapport: Tandartspraktijk SmilePro (Sprint 1)

**Naam tester:** Hussein Kadhim  
**Naam ontwikkelaar:** Hussein Kadhim  
**Datum:** 26-11-2026  
**Klas:** IO-SD-2109C  

| Versie | Opmerkingen | Datum | Door |
|---|---|---|---|
| 0.1 | Features van Sprint 1 (Overzichten) getest voor SmilePro | 26-11-2026 | Hussein Kadhim |
| 1.0 | Testrapport Sprint 1 volledig afgerond met bugs, ontbrekende scenario's en verbetervoorstellen | 26-11-2026 | Hussein Kadhim |

---

## Inhoud
- **Inleiding**
- **Conclusies – SPRINT 1: Overzichten**
  - **User Story 1.1: Agendaoverzicht**
    - Benoem bugs
    - Benoem ontbrekend scenario van bestaande user story
    - Benoem nieuwe user story (verbetervoorstel)
  - **User Story 1.2: Patiëntenoverzicht**
    - Benoem bugs
    - Benoem ontbrekend scenario van bestaande user story
    - Benoem nieuwe user story (verbetervoorstel)

---

## Inleiding
Dit document is opgesteld voor ontwikkelaars, product-owners en testers.  
In dit document worden de testresultaten besproken van de acceptatiecriteria van de User Stories uit **Sprint 1 (Overzichten)** en de bijbehorende verbetervoorstellen.

---

## Conclusies – SPRINT 1: Overzichten

### User Story 1.1: Agendaoverzicht
> **Als** tandarts  
> **Wil ik** een overzicht van mijn geplande afspraken en beschikbare tijdsloten kunnen bekijken  
> **Zodat** ik een duidelijk overzicht heb van mijn werkdag en dubbele boekingen worden voorkomen.

#### Benoem bugs
*Benoem de bugs uit het testresultaat. Als het testresultaat van het happy of unhappy scenario afwijkt van het verwachte resultaat is het een bug.*

**Bugs: TestId 1**
- **Ik doe:** Ik log in als tandarts (`p.jansen@smilepro.nl`) en open het Agendaoverzicht (`/agenda`).
- **Ik zie:** Alle afspraken uit de praktijk worden direct onder elkaar getoond zonder dat standaard op de huidige datum of de ingelogde behandelaar is gefilterd.
- **Ik verwacht:** Dat alle afspraken chronologisch van vroeg naar laat staan gesorteerd en dat ik direct kan zien welke afspraken vandaag bij mij horen.

**Bugs: TestId 2**
- **Ik doe:** Ik open het Agendaoverzicht (`/agenda`) terwijl de MySQL-database offline is gezet.
- **Ik zie:** Het overzicht kan geen afspraken uit de database ophalen en de tellers bovenaan springen op `0`.
- **Ik verwacht:** Dat er geen technische PHP/SQL-foutmelding verschijnt, maar de gebruiksvriendelijke melding: *"De agendagegevens zijn momenteel niet beschikbaar of tijdelijk niet bereikbaar. Probeer het later opnieuw."*

#### Benoem ontbrekend scenario van bestaande user story

**Scenario_03: Zoeken en filteren op behandelaar, patiënt of behandeling in het Agendaoverzicht**
- **Gegeven:** ik ben ingelogd als tandarts en heb toegang tot het Agendaoverzicht
- **Wanneer:** ik in het Agendaoverzicht een naam van een patiënt, behandelaar of behandeling invoer in de zoekbalk
- **En:** de zoekopdracht direct wordt verwerkt
- **Dan:** zie ik uitsluitend de afspraken die overeenkomen met de ingevoerde zoekterm
- **En:** wordt het aantal gevonden afspraken automatisch bijgewerkt.

#### Benoem nieuwe user story (verbetervoorstel)

**Feature: Week- en maandweergave in het Agendaoverzicht**
> **Als** tandarts  
> **Wil ik** kunnen wisselen tussen een dag-, week- en maandweergave in het Agendaoverzicht  
> **Zodat** ik ook op langere termijn kan zien hoe druk mijn agenda is en hoeveel vrije tijdsloten er nog zijn.

**Testscenario's (acceptatiecriteria)**

*Scenario: Succesvol wisselen naar weekweergave (Happy)*
- **Gegeven** ik ben ingelogd als tandarts en sta in het Agendaoverzicht
- **Wanneer** ik op de knop "Weekweergave" klik
- **Dan** worden alle geplande afspraken van de huidige week overzichtelijk per dag getoond
- **En** zie ik direct welke dagen nog vrije tijdsloten hebben.

*Scenario: Mislukt laden van weekweergave door databasefout (Unhappy)*
- **Gegeven** ik ben ingelogd als tandarts en sta in het Agendaoverzicht
- **Wanneer** ik op "Weekweergave" klik terwijl de database niet bereikbaar is
- **Dan** wordt de weekplanning niet geladen
- **En** zie ik de foutmelding *"De weekplanning kan momenteel niet worden geladen door een databasefout."*

---

### User Story 1.2: Patiëntenoverzicht
> **Als** tandartsassistent  
> **Wil ik** een overzicht van patiënten bekijken  
> **Zodat** ik snel de juiste patiënt kan vinden.

#### Benoem bugs
*Benoem de bugs uit het testresultaat. Als het testresultaat van het happy of unhappy scenario afwijkt van het verwachte resultaat is het een bug.*

**Bugs: TestId 1**
- **Ik doe:** Ik log in als tandartsassistent (`f.elamrani@smilepro.nl`) en ga naar het Patiëntenoverzicht (`/patienten`).
- **Ik zie:** Bij patiënten zonder gekoppeld online portaalaccount (`GebruikerId = NULL`, zoals Ahmed El Idrissi) is in het overzicht niet zichtbaar of de patiënt al een portaalaccount heeft.
- **Ik verwacht:** Dat ik per patiënt duidelijk zie of er een actief portaalaccount en medisch dossier gekoppeld is.

**Bugs: TestId 2**
- **Ik doe:** Ik log in als tandartsassistent en open het Patiëntenoverzicht terwijl de database niet werkt.
- **Ik zie:** De tabel met patiënten kan niet worden geladen vanuit de database.
- **Ik verwacht:** Dat de pagina stabiel blijft werken en de foutmelding toont: *"Er kan momenteel geen verbinding worden gemaakt met de patiëntgegevens. Probeer het later opnieuw."*

#### Benoem ontbrekend scenario van bestaande user story

**Scenario_03: Zoeken zonder resultaten in het Patiëntenoverzicht**
- **Gegeven:** ik ben ingelogd als tandartsassistent en sta in het Patiëntenoverzicht
- **Wanneer:** ik een niet-bestaande naam of onbekend patiëntnummer invoer in de zoekbalk
- **Dan:** wordt de lege tabel verborgen
- **En:** zie ik een duidelijke melding dat er geen patiënten zijn gevonden voor de ingevoerde zoekterm.

#### Benoem nieuwe user story (verbetervoorstel)

**Feature: Patiëntgegevens exporteren naar PDF**
> **Als** tandarts of tandartsassistent  
> **Wil ik** het overzicht van een patiënt inclusief dossiergegevens kunnen exporteren naar PDF  
> **Zodat** ik deze eenvoudig kan meegeven aan de patiënt of kan delen bij een doorverwijzing.

**Testscenario's (acceptatiecriteria)**

*Scenario: Succesvol exporteren van patiëntgegevens (Happy)*
- **Gegeven** ik ben ingelogd als tandarts en sta in het Patiëntenoverzicht
- **Wanneer** ik bij een patiënt op de knop "Exporteer PDF" klik
- **Dan** wordt er een PDF-bestand gedownload met de gegevens van de patiënt
- **En** zie ik een bevestiging dat de export is geslaagd.

*Scenario: Mislukt exporteren door databasefout (Unhappy)*
- **Gegeven** ik ben ingelogd als tandarts en sta in het Patiëntenoverzicht
- **Wanneer** ik op "Exporteer PDF" klik terwijl de database niet werkt
- **Dan** wordt er geen PDF gedownload
- **En** zie ik de foutmelding *"Exporteren mislukt door een databasefout."*
