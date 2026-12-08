// TGoalMP.cs
// Modifed from TGoalMenInBlack
// Copyright © 2007, Tilted Mill Entertainment.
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
    internal class TGoalMP : TGoalSimHunterFighter
    {
        private static DataID sTravelingText;
        private static DataID sActingText;
        private static DataID sGoingHomeText;
        private static DataID sTravelID;

        private static int sPatrolRadius;
        private static int sScanRadius;

        private static float sLifespan;

        static TGoalMP()
        {
            sTravelingText = new DataID("MP_TRAVELING_TEXT");
            sActingText = new DataID("MP_ACTING_TEXT");
            sGoingHomeText = new DataID("MP_GOING_HOME_TEXT");
            sTravelID = new DataID("Men In Black Travel List");

            sPatrolRadius = 20;
            sScanRadius = Globals.sLowMemModeEnabled ? 10 : 20; // use first value for low mem systems, otherwise use second value

            sLifespan = 24;
        }

        protected override CS_UnitSim ScanForSims()
        {           
            // get list of nearby criminals
            CS_UnitSimList artistList =
                ((CS_UnitFigure)mGoalData.Owner).GetNearbySims(SimStateFlagIDs.kArtist, sScanRadius);

            CS_UnitSimList spookyList =
                ((CS_UnitFigure)mGoalData.Owner).GetNearbySims(SimStateFlagIDs.kSpooky, sScanRadius);

            ArrayList victims = new ArrayList();
            foreach (CS_UnitSim sim in artistList)
                victims.Add(sim);

            foreach (CS_UnitSim sim in spookyList)
                victims.Add(sim);

            if (victims.Count > 0)
            // there is a victim in the vicinity of the hunter (and they are patrolling)
            {
               int index = Globals.gRandom.Next(victims.Count);
               return (CS_UnitSim)victims[index];
            }

            return null;
        }

        protected override void FinishedCapturingSim()
        {            
            mTargetSim.Kill(mTargetSim.GetStateFlag(SimStateFlagIDs.kSpooky));
            mTargetSim = null;
            mOkayToDie = true;
        }

        protected override void CaptureSim()
        {
            if (mTargetSim.GetStateFlag(SimStateFlagIDs.kSpooky))
                OnSubgoalEnd(eGoalResult.kSuccess); // force an OnSubgoalEnd since the behavior is done
            else
                base.CaptureSim();
        }

        protected override void DoneFighting()
        {
            if (mTargetSim.GetStateFlag(SimStateFlagIDs.kSpooky))
            {
                EndFightEmitter();

                CS_UnitSim aggressor = (CS_UnitSim)mGoalData.Owner;
                mTargetSim.DetachSimAsProp(aggressor);
                OnSubgoalEnd(eGoalResult.kSuccess); // force an OnSubgoalEnd since the behavior is done
            }
            else
                base.DoneFighting();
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
            return sScanRadius;
        }
    }

}