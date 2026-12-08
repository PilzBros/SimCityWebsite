// TGoalMSoldier.cs
// Modified from TGoalPoliceOfficer
//
// Copyright © 2007, Tilted Mill Entertainment.
// PROPRIETARY and CONFIDENTIAL
// 
// Author:    Joe Lavoine
// Date:      
//

using System;
using System.Collections;
using TMill.SC5M;
using BuildingScripts.Utilities;

namespace Scripts.Goals
{
    [Serializable]
    internal class TGoalMSoldier : TGoalSimHunterFighter
    {
        private static DataID sTravelingText;
        private static DataID sActingText;
        private static DataID sGoingHomeText;
        private static DataID sTravelID;

        private static int sPatrolRadius;
        private static int sScanRadius;

        private static float sLifespan;

        static TGoalMSoldier()
        {
            sTravelingText = new DataID("MSOLDIER_TRAVELING_TEXT");
            sActingText = new DataID("MSOLDIER_ACTING_TEXT");
            sGoingHomeText = new DataID("MSOLDIER_GOING_HOME_TEXT");
            sTravelID = new DataID("Police Officer Travel List");

            sPatrolRadius = 30;
            sScanRadius = Globals.sLowMemModeEnabled ? 10 : 20; // use first value for low mem systems, otherwise use second value

            sLifespan = 24;
        }

        protected override CS_UnitSim ScanForSims()
        {
            // get list of nearby criminals
            CS_UnitSimList victimList =
                ((CS_UnitFigure)mGoalData.Owner).GetNearbySims(SimStateFlagIDs.kCriminal, GetScanRadius());

            if (victimList.Count > 0)
            // there is a victim in the vicinity of the hunter (and they are patrolling)
            {
                ArrayList victims = new ArrayList();
                foreach (CS_UnitSim victim in victimList)
                    victims.Add(victim);
                int index = Globals.gRandom.Next(victims.Count);
                CS_UnitSim target = (CS_UnitSim)victims[index];
                target.SendGoalEvent(new TGoalEventBasic((int)eGoalEventType.kGoalEventBeingArrested));
                return target;
            }

            return null;
        }

        protected override void FinishedCapturingSim()
        {
            mTargetSim.Kill(false);
            mTargetSim = null;
            mOkayToDie = true;
        }

        protected override DataID GetTravelingText()
        {
            return sTravelingText;
        }

        protected override DataID GetActingText()
        {
            return sActingText;
        }

        protected override DataID GetGoingHomeText()
        {
            return sGoingHomeText;
        }

        protected override DataID GetTravelID()
        {
            return sTravelID;
        }

        protected override float GetLifespan()
        {
            return sLifespan;
        }

        protected override int GetPatrolRadius()
        {
            return sPatrolRadius;
        }

        protected override int GetScanRadius()
        {
            CS_UnitSim sim = (CS_UnitSim)mGoalData.Owner;
            return (int)(sScanRadius * (sim.GetSimModifier() + 100) / 100.0f);
        }

    }

}
